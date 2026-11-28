<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Exceptions\InvalidDimensionException;
use AmpedWeb\GlideUrl\Tests\TestCase;
use AmpedWeb\GlideUrl\Values\Dimension;
use Intervention\Image\Interfaces\ImageInterface;
use League\Glide\Manipulators\Helpers\Dimension as GlideDimension;
use PHPUnit\Framework\Attributes\DataProvider;

class DimensionTest extends TestCase
{
    /**
     * @return array<string, array{int|string, int}>
     */
    public static function absoluteDimensions(): array
    {
        return [
            'integer' => [450, 450],
            'zero' => [0, 0],
            'integer string' => ['450', 450],
            'leading zeros' => ['007', 7],
            'beyond the integer range' => ['99999999999999999999', PHP_INT_MAX],
            'beyond the float range' => [str_repeat('9', 400), PHP_INT_MAX],
            'large value inside the integer range' => ['9007199254740993', 9007199254740993],
        ];
    }

    #[DataProvider('absoluteDimensions')]
    public function testParsesAnAbsoluteDimensionAsAnInteger(int|string $dimension, int $expected): void
    {
        $this->assertSame($expected, Dimension::parse($dimension)->value);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function relativeDimensions(): array
    {
        return [
            'width' => ['25w', '25w'],
            'height' => ['15h', '15h'],
            'zero' => ['0h', '0h'],
            'full' => ['100w', '100w'],
        ];
    }

    #[DataProvider('relativeDimensions')]
    public function testParsesARelativeDimensionAsAString(string $dimension, string $expected): void
    {
        $this->assertSame($expected, Dimension::parse($dimension)->value);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function relativeDimensionsAboveTheWhole(): array
    {
        return [
            'width' => ['4452w', '100w'],
            'height' => ['1000h', '100h'],
            'beyond the integer range' => ['99999999999999999999w', '100w'],
            'beyond the float range' => [str_repeat('9', 400) . 'w', '100w'],
        ];
    }

    #[DataProvider('relativeDimensionsAboveTheWhole')]
    public function testClampsARelativeDimensionToOneHundred(string $dimension, string $expected): void
    {
        $this->assertSame($expected, Dimension::parse($dimension)->value);
    }

    public function testDropsLeadingZerosFromARelativeDimensionSoGlideCanReadIt(): void
    {
        $image = $this->createStub(ImageInterface::class);
        $image->method('width')->willReturn(200);

        $dimension = Dimension::parse('007w')->value;

        $this->assertSame('7w', $dimension);
        // Glide computes 200 * (7 / 100), which in floating point is a fraction above 14.
        $this->assertEqualsWithDelta(14.0, (new GlideDimension($image))->get((string) $dimension), 0.0001);
    }

    /**
     * @return array<string, array{int|string}>
     */
    public static function negativeDimensions(): array
    {
        return [
            'integer' => [-5],
            'large integer' => [-999999999],
            'integer string' => ['-5'],
        ];
    }

    #[DataProvider('negativeDimensions')]
    public function testThrowsNamingTheValueForANegativeDimension(int|string $dimension): void
    {
        $this->expectException(InvalidDimensionException::class);
        $this->expectExceptionMessage(sprintf('"%s"', $dimension));

        Dimension::parse($dimension);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidDimensions(): array
    {
        return [
            'words' => ['nope'],
            'empty' => [''],
            'decimal' => ['1.5'],
            'signed' => ['+5'],
            'unknown axis' => ['50x'],
            'upper-case axis' => ['50W'],
            'absolute followed by a newline' => ["5\n"],
            'relative followed by a newline' => ["5w\n"],
        ];
    }

    #[DataProvider('invalidDimensions')]
    public function testThrowsNamingTheValueForAStringThatIsNotADimension(string $dimension): void
    {
        $this->expectException(InvalidDimensionException::class);
        $this->expectExceptionMessage(sprintf('"%s"', $dimension));

        Dimension::parse($dimension);
    }
}
