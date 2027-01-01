<?php

declare(strict_types=1);

namespace GoSuccess\UptimeRobot\Model;

/**
 * A value of any JSON type together with the payload it was read from, for
 * models that are read and sent back. PHP arrays cannot tell `{}` from `[]`, so
 * the value alone would change what is sent.
 *
 * @internal
 */
final readonly class ReceivedValue
{
    /**
     * The value as the caller reads it, with objects as arrays.
     */
    public mixed $value;

    /**
     * @param mixed $payload The value as {@see Json::decode()} returns it.
     */
    public function __construct(public mixed $payload)
    {
        $this->value = Cast::mixed($payload);
    }
}
