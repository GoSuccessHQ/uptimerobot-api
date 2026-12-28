<?php

declare(strict_types=1);

namespace GoSuccess\UptimeRobot\Exception;

/**
 * The request conflicts with the current state of the resource (HTTP 409).
 */
final class ConflictException extends ApiException
{
    /**
     * @param int|null $existingMonitorId The monitor that already tracks the provider, when a
     *                                    third-party service monitor was created with
     *                                    `createOnly` (code `026-022`); null for every other
     *                                    conflict (according to the specification).
     */
    public function __construct(
        string $message,
        int $statusCode,
        string $responseBody = '',
        ?string $errorCode = null,
        public readonly ?int $existingMonitorId = null,
    ) {
        parent::__construct($message, $statusCode, $responseBody, $errorCode);
    }
}
