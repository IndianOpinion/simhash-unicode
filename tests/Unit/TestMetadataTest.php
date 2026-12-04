<?php

declare(strict_types=1);

namespace IndianOpinion\Simhash\Tests\Unit;

use IndianOpinion\Simhash\Tests\Support\TestCase;

/**
 * PHPUnit 11 deprecates test metadata in doc-comments and PHPUnit 12 ignores
 * it, so a `@dataProvider` tag there would silently stop feeding its cases.
 * PHPUnit 10 says nothing about it, so this test does. Use attributes such
 * as `#[DataProvider('name')]` instead.
 */
final class TestMetadataTest extends TestCase
{
    private const TAGS = 'after|afterClass|backupGlobals|backupStaticAttributes|backupStaticProperties'
        . '|before|beforeClass|codeCoverageIgnore|covers|coversDefaultClass|coversNothing|dataProvider|depends'
        . '|doesNotPerformAssertions|excludeGlobalVariableFromBackup|excludeStaticPropertyFromBackup'
        . '|group|large|medium|postCondition'
        . '|preCondition|preserveGlobalState|requires|runInSeparateProcess|runTestsInSeparateProcesses|small'
        . '|test|testdox|testWith|ticket|uses';

    public function testNoMetadataInDocComments(): void
    {
        $found = [];
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator(dirname(__DIR__), \FilesystemIterator::SKIP_DOTS)
        );
        foreach ($files as $file) {
            if (!$file instanceof \SplFileInfo || $file->getExtension() !== 'php') {
                continue;
            }
            $source = (string) file_get_contents($file->getPathname());
            foreach (token_get_all($source) as $token) {
                if (!is_array($token) || $token[0] !== T_DOC_COMMENT) {
                    continue;
                }
                if (preg_match('/^\s*\*\s*@(' . self::TAGS . ')\b/mi', $token[1], $m) === 1) {
                    $found[] = basename($file->getPathname()) . ': @' . $m[1];
                }
            }
        }
        self::assertSame([], $found, 'Use PHPUnit attributes, not doc-comment tags.');
    }
}
