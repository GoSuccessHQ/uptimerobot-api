<?php

declare(strict_types=1);

namespace GoSuccess\UptimeRobot\Model;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use stdClass;

/**
 * Formats PHP values for request payloads and query strings.
 *
 * @internal
 */
final class Json
{
    /**
     * Format a date as ISO 8601 in UTC with milliseconds, e.g.
     * `2026-09-18T12:00:00.000Z`: the precision of the dates the API sends,
     * and the one its filters compare with (verified live).
     */
    public static function date(DateTimeInterface $date): string
    {
        return DateTimeImmutable::createFromInterface($date)
            ->setTimezone(new DateTimeZone('UTC'))
            ->format('Y-m-d\TH:i:s.v\Z');
    }

    /**
     * Format a float without exponent notation and independent of the locale.
     */
    public static function float(float $value): string
    {
        $formatted = rtrim(rtrim(\sprintf('%.14F', $value), '0'), '.');

        return $formatted === '-0' ? '0' : $formatted;
    }

    /**
     * Encode a map so that it is sent as a JSON object whatever its keys are.
     * json_encode() writes an array without keys as `[]` rather than `{}`, and
     * one with the keys 0 to n-1, which PHP also makes of "0", as a list.
     *
     * @template T
     *
     * @param array<array-key, T> $map
     *
     * @return array<array-key, T>|stdClass
     */
    public static function map(array $map): array|stdClass
    {
        return array_is_list($map) ? (object) $map : $map;
    }

    /**
     * Encode a value that may be an object, given as an array, or anything else
     * but a list, e.g. a string.
     */
    public static function object(mixed $value): mixed
    {
        return \is_array($value) ? self::map($value) : $value;
    }
}
