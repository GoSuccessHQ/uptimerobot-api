<?php

declare(strict_types=1);

namespace GoSuccess\UptimeRobot\Exception;

use GoSuccess\UptimeRobot\Http\Request;
use GoSuccess\UptimeRobot\Http\Response;
use RuntimeException;
use SensitiveParameter;

/**
 * Base class for all errors reported by the UptimeRobot API as an HTTP error
 * status.
 *
 * The API's error message and code are normalized into the exception message
 * and {@see $errorCode}, while the raw body stays available in
 * {@see $responseBody}.
 */
class ApiException extends RuntimeException implements UptimeRobotException
{
    /**
     * @param int         $statusCode   HTTP status code of the response.
     * @param string      $responseBody Raw response body.
     * @param string|null $errorCode    UptimeRobot's error code, e.g. `003-005` for an
     *                                  invalid API key or `000-004` for a missing monitor.
     *                                  The specification documents what every code
     *                                  means and which HTTP status it comes with;
     *                                  only some errors carry one.
     */
    public function __construct(
        string $message,
        public readonly int $statusCode,
        public readonly string $responseBody = '',
        public readonly ?string $errorCode = null,
    ) {
        parent::__construct($message, $statusCode);
    }

    /**
     * Build the most specific exception type for an error response.
     *
     * @param Request    $request The request that failed. It carries the API key, so
     *                            it is marked sensitive: the exception is created in
     *                            this frame, and its trace must not hold the key.
     * @param float|null $now     Current Unix time, to turn an announced reset time into
     *                            {@see RateLimitException::$retryAfter}; defaults to the
     *                            system time.
     */
    public static function fromResponse(Response $response, #[SensitiveParameter] Request $request, ?float $now = null): self
    {
        $status = $response->statusCode;
        $body = $response->body;
        $details = ErrorDetails::parse($body);

        // The query string may carry filters, which have no place in logs.
        $target = explode('?', $request->uri, 2)[0];
        $message = "{$request->method->value} {$target} failed with HTTP {$status}";

        if ($response->reasonPhrase !== '') {
            $message .= " {$response->reasonPhrase}";
        }

        if ($details->message !== null) {
            $message .= ": {$details->message}";
        }

        if ($details->errorCode !== null) {
            $message .= " ({$details->errorCode})";
        }

        $arguments = [$message, $status, $body, $details->errorCode];

        return match (true) {
            $status === 400 => new BadRequestException(...$arguments),
            $status === 401 => new AuthenticationException(...$arguments),
            $status === 403 => new ForbiddenException(...$arguments),
            $status === 404 => new NotFoundException(...$arguments),
            $status === 409 => new ConflictException(...$arguments, existingMonitorId: $details->existingMonitorId),
            $status === 422 => new ValidationException(...$arguments),
            $status === 429 => new RateLimitException(
                ...$arguments,
                retryAfter: RateLimitException::retryAfter($response, $now ?? microtime(true)),
            ),
            $status >= 500 => new ServerException(...$arguments),
            default => new self(...$arguments),
        };
    }

    /**
     * The decoded JSON error body, or null if the body is not JSON.
     */
    public function decodedBody(): mixed
    {
        return $this->responseBody === '' ? null : json_decode($this->responseBody, true);
    }
}
