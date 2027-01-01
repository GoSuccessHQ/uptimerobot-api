<?php

declare(strict_types=1);

namespace GoSuccess\UptimeRobot\Tests\Unit\Model;

use DateTime;
use DateTimeImmutable;
use GoSuccess\UptimeRobot\Model\Json;
use JsonException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use stdClass;

#[CoversClass(Json::class)]
final class JsonTest extends TestCase
{
    public function testFormatsDatesAsUtcWithMilliseconds(): void
    {
        self::assertSame('2026-09-18T12:30:00.000Z', Json::date(new DateTimeImmutable('2026-09-18T14:30:00+02:00')));
        // The precision of the API's dates, e.g. the start of an incident (verified live).
        self::assertSame('2026-09-16T08:41:11.469Z', Json::date(new DateTime('2026-09-16T08:41:11.469Z')));
        self::assertSame('2026-09-18T12:30:00.999Z', Json::date(new DateTimeImmutable('2026-09-18T12:30:00.999999Z')));
    }

    public function testFormatsFloatsWithoutExponent(): void
    {
        self::assertSame('0.1', Json::float(0.1));
        self::assertSame('0.00001', Json::float(1e-5));
        self::assertSame('100000000000000000000', Json::float(1e20));
        self::assertSame('0', Json::float(-0.0));
        self::assertSame('-2.5', Json::float(-2.5));
    }

    public function testEncodesAnEmptyMapAsObject(): void
    {
        self::assertEquals(new stdClass(), Json::map([]));
        self::assertSame(['a' => 1], Json::map(['a' => 1]));
        self::assertSame('{}', json_encode(Json::map([])));
    }

    public function testEncodesAMapWithTheKeysOfAListAsObject(): void
    {
        // PHP turns the key "0" into the int 0.
        self::assertSame('{"0":"a","1":"b"}', json_encode(Json::map(['0' => 'a', '1' => 'b'])));
        self::assertSame('{"1":"b"}', json_encode(Json::map(['1' => 'b'])));
    }

    public function testEncodesOnlyArraysAsObjects(): void
    {
        self::assertSame('{}', json_encode(Json::object([])));
        self::assertSame('{"0":"a"}', json_encode(Json::object(['0' => 'a'])));
        self::assertSame('{"a":[]}', json_encode(Json::object(['a' => []])));
        self::assertSame('{"a":1}', Json::object('{"a":1}'));
        self::assertNull(Json::object(null));
    }

    public function testDecodesObjectsAsArraysUnlessTheyWouldReadAsLists(): void
    {
        self::assertSame(['a' => ['b' => [1, 'c']], 'd' => []], Json::decode('{"a":{"b":[1,"c"]},"d":[]}'));
        self::assertEquals(['a' => new stdClass(), 'b' => [(object) ['x'], ['1' => 'y']]], Json::decode('{"a":{ },"b":[{"0":"x"},{"1":"y"}]}'));
        // The document itself is an array in any case.
        self::assertSame([], Json::decode('{}'));
        self::assertSame(['x'], Json::decode('{"0":"x"}'));
        self::assertSame(['id' => '12345678901234567890', 'a' => '{}'], Json::decode('{"id":12345678901234567890,"a":"{}"}'));
        self::assertSame(["\0a" => [], 'b' => 1], Json::decode('{"\u0000a":{},"b":1}'));
        self::assertNull(Json::decode('null'));
    }

    public function testRejectsInvalidJson(): void
    {
        $this->expectException(JsonException::class);

        Json::decode('{"a":{}');
    }
}
