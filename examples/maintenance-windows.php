<?php

declare(strict_types=1);

/**
 * List the maintenance windows with their schedules. Read-only.
 *
 *   UPTIMEROBOT_API_KEY=your-api-key php examples/maintenance-windows.php
 */

use GoSuccess\UptimeRobot\Enum\MaintenanceWindowInterval;
use GoSuccess\UptimeRobot\Enum\MaintenanceWindowMonthlyMode;
use GoSuccess\UptimeRobot\UptimeRobot;

/** @var UptimeRobot $uptimeRobot */
$uptimeRobot = require __DIR__ . '/bootstrap.php';

// The specification numbers monthWeekday 1 (Monday) to 7 (Sunday); for the
// days of a weekly window it documents no numbering, and these are the numbers
// the official Terraform provider uses.
$weekdays = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'];
$count = 0;

foreach ($uptimeRobot->maintenanceWindows->all() as $window) {
    $days = array_map(
        static fn(int $day): string => match ($window->interval) {
            MaintenanceWindowInterval::Weekly => $weekdays[$day] ?? "day {$day}",
            MaintenanceWindowInterval::Monthly => $day === -1 ? 'last day' : "day {$day}",
            default => (string) $day,
        },
        $window->days,
    );

    // A monthly window either names days of the month or the Nth weekday.
    $on = $window->monthlyMode === MaintenanceWindowMonthlyMode::Weekday && $window->monthWeekday !== null
        ? ' on the ' . ($window->monthWeekOrdinal === -1 ? 'last ' : "{$window->monthWeekOrdinal}. ")
            . ($weekdays[$window->monthWeekday] ?? "day {$window->monthWeekday}")
        : ($days === [] ? '' : ' on ' . implode(', ', $days));

    // repeatEvery 1 is every interval; more skips, counted from startDate.
    $every = $window->repeatEvery > 1 ? " every {$window->repeatEvery}" . match ($window->interval) {
        MaintenanceWindowInterval::Daily => ' days',
        MaintenanceWindowInterval::Weekly => ' weeks',
        MaintenanceWindowInterval::Monthly => ' months',
        default => '',
    } : '';

    // startDate anchors a recurrence, date is the day of a one-time window.
    $span = ($window->startDate === null ? '' : " from {$window->startDate}")
        . ($window->date === null ? '' : " on {$window->date}")
        . ($window->endDate === null ? '' : " until {$window->endDate}");

    printf(
        "#%d %s: %s%s%s at %s%s for %d min, %s, %s%s\n",
        $window->id,
        $window->name,
        $window->interval->value ?? '?',
        $every,
        $on,
        $window->time,
        $span,
        $window->duration,
        $window->autoAddMonitors ? 'all monitors' : count($window->monitorIds) . ' monitor(s)',
        $window->status->value ?? '?',
        $window->nextMaintenanceStart === null ? '' : ', next ' . $window->nextMaintenanceStart->format('Y-m-d H:i'),
    );
    ++$count;
}

if ($count === 0) {
    echo "No maintenance windows.\n";
}
