<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Exceptions\InvalidColorException;
use AmpedWeb\GlideUrl\Tests\TestCase;
use AmpedWeb\GlideUrl\Values\Color;
use League\Glide\Manipulators\Helpers\Color as GlideColor;
use PHPUnit\Framework\Attributes\DataProvider;

class ColorTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function rgbHexColors(): array
    {
        return [
            'three digits' => ['fff', 'FFF'],
            'six digits' => ['ff0000', 'FF0000'],
        ];
    }

    #[DataProvider('rgbHexColors')]
    public function testParsesAnRgbHexColorInUpperCase(string $color, string $expected): void
    {
        $this->assertSame($expected, Color::parse($color)->value);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function argbHexColors(): array
    {
        return [
            'one decimal alpha digit and three hex digits' => ['5abc', '5ABC'],
            'two decimal alpha digits and six hex digits' => ['50ff0000', '50FF0000'],
        ];
    }

    #[DataProvider('argbHexColors')]
    public function testParsesAnArgbHexColorWithDecimalAlphaInUpperCase(string $color, string $expected): void
    {
        $this->assertSame($expected, Color::parse($color)->value);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function hexAlphaColors(): array
    {
        return [
            'AFFF' => ['AFFF'],
            'ABCD' => ['ABCD'],
            'FFFFFFAA' => ['FFFFFFAA'],
        ];
    }

    #[DataProvider('hexAlphaColors')]
    public function testThrowsForAnAlphaWrittenInHexDigits(string $color): void
    {
        $this->expectException(InvalidColorException::class);
        $this->expectExceptionMessage(sprintf('"%s"', $color));

        Color::parse($color);
    }

    public function testThrowsForAHexColorFollowedByANewline(): void
    {
        $this->expectException(InvalidColorException::class);

        Color::parse("fff\n");
    }

    /**
     * @return array<string, array{string}>
     */
    public static function acceptedHexColors(): array
    {
        return [
            'three digits, lower case' => ['fff'],
            'three digits, upper case' => ['ABC'],
            'four digits, alpha 5' => ['5abc'],
            'four digits, alpha 0' => ['0FFF'],
            'four digits, all decimal' => ['9000'],
            'six digits, lower case' => ['ff0000'],
            'six digits, upper case' => ['ABCDEF'],
            'eight digits, alpha 50' => ['50ff0000'],
            'eight digits, alpha 00' => ['00ABCDEF'],
            'eight digits, all decimal' => ['99999999'],
        ];
    }

    #[DataProvider('acceptedHexColors')]
    public function testEveryAcceptedHexColorMatchesAGlidePattern(string $color): void
    {
        $this->assertTrue(self::matchesAGlidePattern(Color::parse($color)->value));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function rejectedHexLikeColors(): array
    {
        return [
            'one digit' => ['f'],
            'two digits' => ['ff'],
            'four digits, hex alpha' => ['AFFF'],
            'four digits, hex alpha ABCD' => ['ABCD'],
            'five digits' => ['fffff'],
            'seven digits' => ['fffffff'],
            'eight digits, hex alpha' => ['FFFFFFAA'],
            'eight digits, first alpha digit hex' => ['A0FFFFFF'],
            'eight digits, second alpha digit hex' => ['0AFFFFFF'],
            'nine digits' => ['fffffffff'],
            'ten digits' => ['ffffffffff'],
            'non-hex digit' => ['ffg'],
            'six characters, not hex' => ['xyzabc'],
            'four characters, not hex after the alpha digit' => ['5xyz'],
            'eight characters, not hex after the alpha digits' => ['50xyzabc'],
            'eight digits with alpha, and one more' => ['0123CDEF1'],
        ];
    }

    #[DataProvider('rejectedHexLikeColors')]
    public function testEveryRejectedHexLikeColorMatchesNoGlidePattern(string $color): void
    {
        $this->assertFalse(self::matchesAGlidePattern($color));

        $this->expectException(InvalidColorException::class);

        Color::parse($color);
    }

    public function testEveryColorNameResolvesThroughGlide(): void
    {
        $glideColor = new GlideColor('fff');

        foreach (Color::NAMES as $name) {
            $this->assertNotNull($glideColor->getHexFromColorName($name), $name);
            $this->assertSame($name, Color::parse($name)->value);
        }
    }

    // The test above proves each listed name is one Glide knows; this one fails when a name is dropped from the list.
    public function testTheColorNameListHoldsEveryNameGlideKnew(): void
    {
        $this->assertCount(141, array_unique(Color::NAMES));
    }

    public function testParsesAColorNameInLowerCase(): void
    {
        $this->assertSame('aliceblue', Color::parse('AliceBlue')->value);
    }

    private static function matchesAGlidePattern(string $color): bool
    {
        foreach ([GlideColor::SHORT_RGB, GlideColor::SHORT_ARGB, GlideColor::LONG_RGB, GlideColor::LONG_ARGB] as $pattern) {
            if (preg_match($pattern, $color) === 1) {
                return true;
            }
        }

        return false;
    }

    public function testThrowsNamingTheValueForAnUnknownColor(): void
    {
        $this->expectException(InvalidColorException::class);
        $this->expectExceptionMessage('"nope" is not a Glide color: expected a color name');

        Color::parse('nope');
    }
}
