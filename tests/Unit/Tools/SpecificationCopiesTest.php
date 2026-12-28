<?php

declare(strict_types=1);

namespace GoSuccess\UptimeRobot\Tests\Unit\Tools;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

/**
 * The generator reads the response of POST /monitors as a MonitorDto, by
 * configuration, and so never looks at the schema the specification gives it.
 * This notices when that copy stops being one.
 */
#[CoversNothing]
final class SpecificationCopiesTest extends TestCase
{
    public function testACreatedMonitorIsAMonitorPlusCreated(): void
    {
        $specification = json_decode((string) file_get_contents(__DIR__ . '/../../../resources/specs/uptimerobot.json'), true, 512, \JSON_THROW_ON_ERROR);
        self::assertIsArray($specification);
        self::assertIsArray($specification['components']);
        self::assertIsArray($specification['components']['schemas']);

        $monitor = $specification['components']['schemas']['MonitorDto'];
        $created = $specification['components']['schemas']['CreateMonitorResponseDto'];
        self::assertIsArray($created);
        self::assertIsArray($created['properties']);
        self::assertIsArray($created['properties']['created']);
        self::assertSame('boolean', $created['properties']['created']['type']);
        self::assertNotContains('created', (array) $created['required']);

        unset($created['properties']['created']);

        self::assertEquals($monitor, $created);
    }
}
