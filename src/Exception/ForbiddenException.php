<?php

declare(strict_types=1);

namespace GoSuccess\UptimeRobot\Exception;

/**
 * The API key is valid but not allowed to perform the request (HTTP 403), e.g. because
 * the plan does not include the feature. The specification also documents a 403 for some
 * writes without write permission, while its error table answers a write with a read-only
 * key with a 401, an {@see AuthenticationException}.
 */
final class ForbiddenException extends ApiException {}
