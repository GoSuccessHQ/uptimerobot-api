<?php

declare(strict_types=1);

namespace GoSuccess\UptimeRobot\Tests\Unit\Tools;

use GoSuccess\UptimeRobot\Tests\Support\Generator\GeneratorFixture;
use GoSuccess\UptimeRobot\Tools\Files;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use RuntimeException;

#[CoversClass(Files::class)]
final class FilesTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        $this->root = GeneratorFixture::temporaryDirectory();
    }

    protected function tearDown(): void
    {
        GeneratorFixture::remove($this->root);
    }

    public function testWritesAndDeletesFiles(): void
    {
        $path = "{$this->root}/new/directory/file.txt";

        Files::write($path, 'content');
        self::assertStringEqualsFile($path, 'content');

        Files::write($path, '');
        self::assertStringEqualsFile($path, '');

        Files::delete($path);
        self::assertFileDoesNotExist($path);
    }

    public function testReportsAFileThatCannotBeWritten(): void
    {
        // A directory of that name fails for every user, root included.
        mkdir("{$this->root}/taken");

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("Unable to write {$this->root}/taken: ");

        Files::write("{$this->root}/taken", 'content');
    }

    public function testReportsADirectoryThatCannotBeCreated(): void
    {
        file_put_contents("{$this->root}/taken", '');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("Unable to create {$this->root}/taken/sub: ");

        Files::write("{$this->root}/taken/sub/file.txt", 'content');
    }

    public function testReportsAFileThatCannotBeDeleted(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("Unable to delete {$this->root}/missing.txt: ");

        Files::delete("{$this->root}/missing.txt");
    }
}
