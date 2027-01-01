<?php

declare(strict_types=1);

namespace GoSuccess\UptimeRobot\Exception;

/**
 * The API key is missing or invalid (HTTP 401), or, according to the error table of the
 * specification, it is read-only or its user has no write rights, and the request was a
 * write (code 003-001).
 */
final class AuthenticationException extends ApiException {}
