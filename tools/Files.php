<?php

declare(strict_types=1);

namespace GoSuccess\UptimeRobot\Tools;

use RuntimeException;

/**
 * File operations that throw when they fail. PHP's own functions only report
 * a warning, after which a tool would claim success and exit with 0.
 */
final class Files
{
    /**
     * Write a file and create its directory if needed.
     */
    public static function write(string $path, string $content): void
    {
        error_clear_last();
        $directory = \dirname($path);

        if (!is_dir($directory) && !@mkdir($directory, 0o775, true) && !is_dir($directory)) {
            throw new RuntimeException("Unable to create {$directory}" . self::reason());
        }

        // A full disk can also cut the content short.
        if (@file_put_contents($path, $content) !== \strlen($content)) {
            throw new RuntimeException("Unable to write {$path}" . self::reason());
        }
    }

    public static function delete(string $path): void
    {
        error_clear_last();

        if (!@unlink($path)) {
            throw new RuntimeException("Unable to delete {$path}" . self::reason());
        }
    }

    private static function reason(): string
    {
        $error = error_get_last();

        return $error === null ? '.' : ": {$error['message']}";
    }
}
