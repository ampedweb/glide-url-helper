<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Exceptions\GlideUrlException;
use AmpedWeb\GlideUrl\Exceptions\InvalidBorderException;
use AmpedWeb\GlideUrl\Exceptions\InvalidBorderMethodException;
use AmpedWeb\GlideUrl\Exceptions\InvalidColourException;
use AmpedWeb\GlideUrl\Exceptions\InvalidCropException;
use AmpedWeb\GlideUrl\Exceptions\InvalidCropPositionException;
use AmpedWeb\GlideUrl\Exceptions\InvalidDimensionException;
use AmpedWeb\GlideUrl\Exceptions\InvalidFilterException;
use AmpedWeb\GlideUrl\Exceptions\InvalidFitException;
use AmpedWeb\GlideUrl\Exceptions\InvalidFlipException;
use AmpedWeb\GlideUrl\Exceptions\InvalidFormatException;
use AmpedWeb\GlideUrl\Exceptions\InvalidMarkException;
use AmpedWeb\GlideUrl\Exceptions\InvalidMarkFitException;
use AmpedWeb\GlideUrl\Exceptions\InvalidMarkPositionException;
use AmpedWeb\GlideUrl\Exceptions\InvalidOrientationException;
use AmpedWeb\GlideUrl\Exceptions\InvalidSizeException;
use AmpedWeb\GlideUrl\Tests\TestCase;
use Exception;
use PHPUnit\Framework\Attributes\DataProvider;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

// Callers catch these by parent, so a re-parented exception escapes a catch block that used to stop it.
class ExceptionHierarchyTest extends TestCase
{
    private const string EXCEPTIONS_NAMESPACE = 'AmpedWeb\\GlideUrl\\Exceptions\\';

    /**
     * Exception class to its direct parent.
     */
    private const array PARENTS = [
        GlideUrlException::class => Exception::class,
        InvalidBorderException::class => GlideUrlException::class,
        InvalidBorderMethodException::class => InvalidBorderException::class,
        InvalidColourException::class => GlideUrlException::class,
        InvalidCropException::class => GlideUrlException::class,
        InvalidCropPositionException::class => InvalidCropException::class,
        InvalidDimensionException::class => GlideUrlException::class,
        InvalidFilterException::class => GlideUrlException::class,
        InvalidFitException::class => GlideUrlException::class,
        InvalidFlipException::class => GlideUrlException::class,
        InvalidFormatException::class => GlideUrlException::class,
        InvalidMarkException::class => GlideUrlException::class,
        InvalidMarkFitException::class => InvalidMarkException::class,
        InvalidMarkPositionException::class => InvalidMarkException::class,
        InvalidOrientationException::class => GlideUrlException::class,
        InvalidSizeException::class => GlideUrlException::class,
    ];

    /**
     * @return array<string, array{class-string, class-string}>
     */
    public static function exceptionParents(): array
    {
        $cases = [];
        foreach (self::PARENTS as $exception => $parent) {
            $cases[substr($exception, strlen(self::EXCEPTIONS_NAMESPACE))] = [$exception, $parent];
        }

        return $cases;
    }

    /**
     * @param class-string $exception
     * @param class-string $parent
     */
    #[DataProvider('exceptionParents')]
    public function testExtendsItsDirectParentAndGlideUrlException(string $exception, string $parent): void
    {
        $this->assertSame($parent, get_parent_class($exception));
        $this->assertTrue(is_a($exception, GlideUrlException::class, true));
    }

    // Fails when an exception is added under src/Exceptions/, at any depth, without being pinned above.
    public function testEveryExceptionClassIsPinned(): void
    {
        $directory = dirname(__DIR__, 2) . '/src/Exceptions/';

        $declared = [];
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory)) as $file) {
            if (!$file instanceof SplFileInfo || $file->getExtension() !== 'php') {
                continue;
            }

            // A file in a subdirectory declares a class in the matching sub-namespace.
            $relativePath = substr($file->getPathname(), strlen($directory), -strlen('.php'));
            $declared[] = self::EXCEPTIONS_NAMESPACE . str_replace('/', '\\', $relativePath);
        }

        $pinned = array_keys(self::PARENTS);

        sort($declared);
        sort($pinned);

        $this->assertSame($pinned, $declared);
    }
}
