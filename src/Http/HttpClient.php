<?php

declare(strict_types=1);

namespace GoSuccess\UptimeRobot\Http;

use GoSuccess\UptimeRobot\Exception\TransportException;
use SensitiveParameter;

/**
 * Minimal HTTP transport abstraction.
 *
 * The library ships with {@see CurlHttpClient} (no Composer dependencies). Provide
 * your own implementation to route requests through an existing HTTP stack, e.g.
 * Guzzle, without the library depending on it.
 */
interface HttpClient
{
    /**
     * Send a request and return the response.
     *
     * Implementations MUST:
     * - throw a {@see TransportException} for transport-level failures (connection
     *   errors, timeouts, …), but never for HTTP error status codes, which are
     *   returned as a normal {@see Response};
     * - return the response headers with lower-cased names;
     * - not follow redirects, so the API key is never sent to another host.
     *
     * An HTTP stack may send a request again on its own, as libcurl does when a
     * reused connection is lost before the answer. Prevent that for writes, e.g.
     * with a new connection, or a resource may be created twice.
     *
     * The request carries the API key in its `Authorization` header. Mark the
     * parameter `#[SensitiveParameter]` in an implementation as well (PHP does
     * not inherit the attribute), so that a stack trace with arguments never
     * holds the key.
     *
     * @throws TransportException
     */
    public function send(#[SensitiveParameter] Request $request): Response;
}
