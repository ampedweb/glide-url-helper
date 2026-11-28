<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Enums\Format;
use AmpedWeb\GlideUrl\Exceptions\InvalidFormatException;
use AmpedWeb\GlideUrl\FluentUrlBuilder;
use AmpedWeb\GlideUrl\Tests\TestCase;
use Closure;
use PHPUnit\Framework\Attributes\DataProvider;

class EncodeTest extends TestCase
{
    /**
     * @param Closure(FluentUrlBuilder, int): FluentUrlBuilder $encode
     */
    #[DataProvider('formatMethods')]
    public function testFormatMethodSetsItsGlideFormatAndQuality(Closure $encode, string $expectedFormat): void
    {
        $encode($this->glideUrl, 50);

        $this->assertSame(['fm' => $expectedFormat, 'q' => 50], $this->glideUrl->getParams());
    }

    /**
     * @param Closure(FluentUrlBuilder, int): FluentUrlBuilder $encode
     */
    #[DataProvider('formatMethods')]
    public function testAFormatMethodClampsAQualityAboveOneHundred(Closure $encode, string $expectedFormat): void
    {
        $encode($this->glideUrl, 500);

        $this->assertSame(['fm' => $expectedFormat, 'q' => 100], $this->glideUrl->getParams());
    }

    /**
     * @param Closure(FluentUrlBuilder, int): FluentUrlBuilder $encode
     */
    #[DataProvider('formatMethods')]
    public function testAFormatMethodClampsAQualityBelowZero(Closure $encode, string $expectedFormat): void
    {
        $encode($this->glideUrl, -5);

        $this->assertSame(['fm' => $expectedFormat, 'q' => 0], $this->glideUrl->getParams());
    }

    /**
     * @return array<string, array{Closure(FluentUrlBuilder, int): FluentUrlBuilder, string}>
     */
    public static function formatMethods(): array
    {
        return [
            'avif' => [fn (FluentUrlBuilder $builder, int $quality): FluentUrlBuilder => $builder->avif($quality), 'avif'],
            'gif' => [fn (FluentUrlBuilder $builder, int $quality): FluentUrlBuilder => $builder->gif($quality), 'gif'],
            'heic' => [fn (FluentUrlBuilder $builder, int $quality): FluentUrlBuilder => $builder->heic($quality), 'heic'],
            'jpeg' => [fn (FluentUrlBuilder $builder, int $quality): FluentUrlBuilder => $builder->jpeg($quality), 'jpg'],
            'pjpeg' => [fn (FluentUrlBuilder $builder, int $quality): FluentUrlBuilder => $builder->pjpeg($quality), 'pjpg'],
            'jxl' => [fn (FluentUrlBuilder $builder, int $quality): FluentUrlBuilder => $builder->jxl($quality), 'jxl'],
            'png' => [fn (FluentUrlBuilder $builder, int $quality): FluentUrlBuilder => $builder->png($quality), 'png'],
            'tiff' => [fn (FluentUrlBuilder $builder, int $quality): FluentUrlBuilder => $builder->tiff($quality), 'tiff'],
            'webp' => [fn (FluentUrlBuilder $builder, int $quality): FluentUrlBuilder => $builder->webp($quality), 'webp'],
        ];
    }

    public function testFormatWithACaseStoresItsGlideValue(): void
    {
        $this->glideUrl->format(Format::Webp);

        $this->assertSame('webp', $this->glideUrl->getParams()['fm']);
    }

    public function testFormatWithAGlideValueStoresIt(): void
    {
        $this->glideUrl->format('webp');

        $this->assertSame('webp', $this->glideUrl->getParams()['fm']);
    }

    public function testFormatWithAnUnknownValueThrowsNamingIt(): void
    {
        $this->expectException(InvalidFormatException::class);
        $this->expectExceptionMessage(
            '"bmp" is not a Glide format: expected one of "avif", "gif", "heic", "jpg", "pjpg", "jxl", "png", '
            . '"tiff", "webp".',
        );

        $this->glideUrl->format('bmp');
    }

    public function testFormatLeavesAQualitySetBeforeInPlace(): void
    {
        $this->glideUrl->quality(60)->format(Format::Webp);

        $this->assertSame(['q' => 60, 'fm' => 'webp'], $this->glideUrl->getParams());
    }

    public function testFormatWithNoArgumentRemovesAFormatSetBefore(): void
    {
        $this->glideUrl->format(Format::Webp)->format();

        $this->assertArrayNotHasKey('fm', $this->glideUrl->getParams());
    }

    public function testQualityInsideTheRangeIsStoredAsGiven(): void
    {
        $this->glideUrl->quality(60);

        $this->assertSame(['q' => 60], $this->glideUrl->getParams());
    }

    public function testQualityWithNoArgumentRemovesAQualitySetBefore(): void
    {
        $this->glideUrl->quality(60)->quality();

        $this->assertArrayNotHasKey('q', $this->glideUrl->getParams());
    }

    public function testAFormatCallWithNoQualityClearsAQualitySetBefore(): void
    {
        $this->glideUrl->quality(60)->webp();

        $this->assertArrayNotHasKey('q', $this->glideUrl->getParams());
    }

    public function testQualityAboveOneHundredIsClampedToOneHundred(): void
    {
        $this->glideUrl->quality(500);

        $this->assertSame(100, $this->glideUrl->getParams()['q']);
    }

    public function testQualityBelowZeroIsClampedToZero(): void
    {
        $this->glideUrl->quality(-5);

        $this->assertSame(0, $this->glideUrl->getParams()['q']);
    }

    public function testQualityOfZeroIsStoredAndNotTreatedAsNoQuality(): void
    {
        $this->glideUrl->quality(0);

        $this->assertSame(['q' => 0], $this->glideUrl->getParams());
    }
}
