<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Enums\Border;
use AmpedWeb\GlideUrl\Enums\Crop;
use AmpedWeb\GlideUrl\Enums\Filter;
use AmpedWeb\GlideUrl\Enums\Fit;
use AmpedWeb\GlideUrl\Enums\Flip;
use AmpedWeb\GlideUrl\Enums\Format;
use AmpedWeb\GlideUrl\Enums\Position;
use AmpedWeb\GlideUrl\Enums\Rotate;
use AmpedWeb\GlideUrl\Tests\TestCase;
use BackedEnum;
use PHPUnit\Framework\Attributes\DataProvider;

// The values are written out by hand, never read back from the enums, because they are what reaches Glide:
// a renamed value would build URLs that Glide silently ignores. Glide keeps most of these lists inside its
// manipulator methods, so the literal lists below are the pin; they were checked against
// vendor/league/glide/src/Manipulators/ and vendor/league/glide/src/Api/Encoder.php.
class EnumValuesTest extends TestCase
{
    private const array FORMAT_VALUES = [
        'Avif' => 'avif',
        'Gif' => 'gif',
        'Heic' => 'heic',
        'Jpeg' => 'jpg',
        'ProgressiveJpeg' => 'pjpg',
        'JpegXl' => 'jxl',
        'Png' => 'png',
        'Tiff' => 'tiff',
        'Webp' => 'webp',
    ];

    /**
     * @return array<string, array{class-string<BackedEnum>, array<string, string>}>
     */
    public static function enumValues(): array
    {
        return [
            'Border' => [Border::class, [
                'Overlay' => 'overlay',
                'Shrink' => 'shrink',
                'Expand' => 'expand',
            ]],
            'Crop' => [Crop::class, [
                'TopLeft' => 'crop-top-left',
                'Top' => 'crop-top',
                'TopRight' => 'crop-top-right',
                'Left' => 'crop-left',
                'Centre' => 'crop-center',
                'Right' => 'crop-right',
                'BottomLeft' => 'crop-bottom-left',
                'Bottom' => 'crop-bottom',
                'BottomRight' => 'crop-bottom-right',
            ]],
            'Filter' => [Filter::class, [
                'Greyscale' => 'greyscale',
                'Sepia' => 'sepia',
            ]],
            'Fit' => [Fit::class, [
                'Contain' => 'contain',
                'Crop' => 'crop',
                'Cover' => 'cover',
                'Fill' => 'fill',
                'FillMax' => 'fill-max',
                'Max' => 'max',
                'Stretch' => 'stretch',
            ]],
            'Flip' => [Flip::class, [
                'Both' => 'both',
                'Horizontal' => 'h',
                'Vertical' => 'v',
            ]],
            'Format' => [Format::class, self::FORMAT_VALUES],
            'Position' => [Position::class, [
                'TopLeft' => 'top-left',
                'Top' => 'top',
                'TopRight' => 'top-right',
                'Left' => 'left',
                'Right' => 'right',
                'Centre' => 'center',
                'BottomLeft' => 'bottom-left',
                'Bottom' => 'bottom',
                'BottomRight' => 'bottom-right',
            ]],
            'Rotate' => [Rotate::class, [
                'Auto' => 'auto',
                'R0' => '0',
                'R90' => '90',
                'R180' => '180',
                'R270' => '270',
            ]],
        ];
    }

    /**
     * Fails when a case is renamed, re-valued, added or removed without this list changing with it.
     *
     * @param class-string<BackedEnum> $enum
     * @param array<string, string> $expected case name to Glide value
     */
    #[DataProvider('enumValues')]
    public function testEveryCaseCarriesItsGlideValue(string $enum, array $expected): void
    {
        $actual = [];
        foreach ($enum::cases() as $case) {
            $actual[$case->name] = $case->value;
        }

        // Case order is not part of the contract, so both sides are sorted by name before comparing.
        ksort($expected);
        ksort($actual);

        $this->assertSame($expected, $actual);
    }

    // Fails when an enum is added under src/Enums/ without being pinned above.
    public function testEveryEnumIsPinned(): void
    {
        $files = glob(dirname(__DIR__, 2) . '/src/Enums/*.php');
        $this->assertIsArray($files);

        $declared = array_map(static fn (string $file): string => basename($file, '.php'), $files);
        $pinned = array_keys(self::enumValues());

        sort($declared);
        sort($pinned);

        $this->assertSame($pinned, $declared);
    }
}
