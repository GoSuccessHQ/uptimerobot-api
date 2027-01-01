<?php

declare(strict_types=1);

namespace GoSuccess\UptimeRobot\Tools\Generator;

use RuntimeException;

/**
 * One operation (path + method) of a specification.
 */
final class Operation
{
    public readonly string $id;

    /** @var list<Parameter> */
    public readonly array $parameters;

    /**
     * @param array<array-key, mixed> $node
     * @param array<array-key, mixed> $sharedParameters Path-level parameters.
     * @param bool                    $ambiguousId      Whether other operations share the operationId,
     *                                                  in which case "METHOD /path" identifies it.
     */
    public function __construct(
        public readonly Spec $spec,
        public readonly string $method,
        public readonly string $path,
        public readonly array $node,
        array $sharedParameters = [],
        bool $ambiguousId = false,
    ) {
        $operationId = self::operationId($node);
        $this->id = $operationId !== null && !$ambiguousId ? $operationId : "{$method} {$path}";

        $parameters = [];

        foreach ([...$sharedParameters, ...(\is_array($node['parameters'] ?? null) ? $node['parameters'] : [])] as $parameter) {
            if (\is_array($parameter)) {
                $parsed = new Parameter($spec, $parameter);
                // Operation-level parameters override path-level ones.
                $parameters["{$parsed->in}:{$parsed->name}"] = $parsed;
            }
        }

        $this->parameters = array_values($parameters);
    }

    /**
     * @param array<array-key, mixed> $node
     */
    public static function operationId(array $node): ?string
    {
        $operationId = $node['operationId'] ?? null;

        return \is_string($operationId) && $operationId !== '' ? $operationId : null;
    }

    public function summary(): ?string
    {
        return $this->string('summary');
    }

    public function description(): ?string
    {
        return $this->string('description');
    }

    public function isDeprecated(): bool
    {
        return ($this->node['deprecated'] ?? false) === true;
    }

    /**
     * @return list<string>
     */
    public function tags(): array
    {
        $tags = $this->node['tags'] ?? null;

        return \is_array($tags) ? array_values(array_filter($tags, is_string(...))) : [];
    }

    /**
     * @return list<Parameter>
     */
    public function parametersIn(string $location): array
    {
        return array_values(array_filter($this->parameters, static fn(Parameter $parameter): bool => $parameter->in === $location));
    }

    /**
     * Path placeholders in the order they appear, e.g. ['pspId', 'id'].
     *
     * @return list<string>
     */
    public function pathPlaceholders(): array
    {
        preg_match_all('/\{([^}]+)\}/', $this->path, $matches);

        return $matches[1];
    }

    /**
     * The JSON request body schema, if the operation accepts one.
     */
    public function requestSchema(): ?Schema
    {
        $content = $this->requestContent();

        foreach (['application/json', 'text/json', 'application/*+json'] as $type) {
            $media = $content[$type] ?? null;

            if (\is_array($media) && \is_array($media['schema'] ?? null)) {
                return new Schema($this->spec, $media['schema']);
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public function requestContentTypes(): array
    {
        return array_map(strval(...), array_keys($this->requestContent()));
    }

    public function isRequestBodyRequired(): bool
    {
        $body = $this->node['requestBody'] ?? null;

        return \is_array($body) && ($body['required'] ?? false) === true;
    }

    /**
     * Successful (2xx) responses: status code => JSON schema, or null for a
     * response without a JSON body.
     *
     * @return array<int, Schema|null>
     */
    public function successResponses(): array
    {
        return array_map($this->responseSchema(...), $this->successContents());
    }

    /**
     * Content types of the successful responses, e.g. to detect binary downloads.
     *
     * @return list<string>
     */
    public function successContentTypes(): array
    {
        $types = [];

        foreach ($this->successContents() as $content) {
            $types = [...$types, ...array_keys($content)];
        }

        return array_values(array_unique($types));
    }

    /**
     * Content types of the successful responses that have content, but none
     * with a schema the generator reads.
     *
     * @return list<string>
     */
    public function unreadableContentTypes(): array
    {
        $types = [];

        foreach ($this->successContents() as $content) {
            if ($this->responseSchema($content) === null) {
                $types = [...$types, ...array_keys($content)];
            }
        }

        return array_values(array_unique($types));
    }

    /**
     * The schema of the JSON among the media types of a response.
     *
     * @param array<string, mixed> $content
     */
    private function responseSchema(array $content): ?Schema
    {
        foreach (['application/json', 'text/json', 'text/plain', '*/*'] as $type) {
            $media = $content[$type] ?? null;

            if (\is_array($media) && \is_array($media['schema'] ?? null)) {
                return new Schema($this->spec, $media['schema']);
            }
        }

        return null;
    }

    /**
     * The media types of every successful (2xx) response by status code; the
     * types are in lower case and without parameters such as the charset.
     *
     * @return array<int, array<string, mixed>>
     */
    private function successContents(): array
    {
        $responses = \is_array($this->node['responses'] ?? null) ? $this->node['responses'] : [];
        $result = [];

        foreach ($responses as $status => $response) {
            if (strtoupper((string) $status) === '2XX') {
                throw new RuntimeException("{$this->id}: the response {$status} is not supported, only single status codes are; configure its schema or 'void' as response.");
            }

            $code = (int) $status;

            if ($code < 200 || $code >= 300 || !\is_array($response)) {
                continue;
            }

            if (\is_string($response['$ref'] ?? null)) {
                $response = $this->spec->response($response['$ref']);
            }

            $content = [];

            foreach (\is_array($response['content'] ?? null) ? $response['content'] : [] as $type => $media) {
                $content[strtolower(trim(explode(';', (string) $type, 2)[0]))] ??= $media;
            }

            $result[$code] = $content;
        }

        ksort($result);

        return $result;
    }

    /**
     * @return array<array-key, mixed>
     */
    private function requestContent(): array
    {
        $body = $this->node['requestBody'] ?? null;
        $content = \is_array($body) ? ($body['content'] ?? null) : null;

        return \is_array($content) ? $content : [];
    }

    private function string(string $key): ?string
    {
        $value = $this->node[$key] ?? null;

        return \is_string($value) && trim($value) !== '' ? $value : null;
    }
}
