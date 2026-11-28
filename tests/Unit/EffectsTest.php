<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Exceptions\InvalidFilterException;
use AmpedWeb\GlideUrl\Enums\Filter;
use AmpedWeb\GlideUrl\Tests\Support\GlideServer;
use AmpedWeb\GlideUrl\Tests\TestCase;
use PHPUnit\Framework\Attributes\TestWith;

class EffectsTest extends TestCase
{

    public function testBlurIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->blur(30));
    }

    public function testPixelIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->pixel(30));
    }

    public function testFiltIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->filt('greyscale'));
    }

    public function testFiltCanBeRemoved(): void
    {
        $this->glideUrl->filt(Filter::Greyscale)->filt();

        $this->assertArrayNotHasKey('filt', $this->glideUrl->getParams());
    }

    public function testBlurSetsCorrectValues(): void
    {
        $this->glideUrl->blur(45);
        $this->assertSame(45, $this->glideUrl->getParams()['blur']);
    }

    public function testPixelSetsCorrectValues(): void
    {
        $this->glideUrl->pixel(995);
        $this->assertSame(995, $this->glideUrl->getParams()['pixel']);
    }

    public function testFiltSetsCorrectValues(): void
    {
        $this->glideUrl->filt(Filter::Sepia);
        $this->assertSame(Filter::Sepia->value, $this->glideUrl->getParams()['filt']);
    }

    public function testFiltAcceptsTheGlideValueAsAString(): void
    {
        $this->glideUrl->filt('sepia');
        $this->assertSame('sepia', $this->glideUrl->getParams()['filt']);
    }

    public function testFilterStoresTheStringValueOfACase(): void
    {
        $this->glideUrl->filter(Filter::Greyscale);
        $this->assertSame('greyscale', $this->glideUrl->getParams()['filt']);
    }

    public function testFilterWritesTheFiltKeyForTheCaseItWasGiven(): void
    {
        $this->glideUrl->filter(Filter::Sepia);

        $this->assertSame(['filt' => 'sepia'], $this->glideUrl->getParams());
    }

    public function testFilterWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->filt(Filter::Sepia)->filter();

        $this->assertArrayNotHasKey('filt', $this->glideUrl->getParams());
    }

    public function testALaterFiltReplacesAnEarlierOne(): void
    {
        $this->glideUrl->filt(Filter::Greyscale)->filt(Filter::Sepia);
        $this->assertSame('sepia', $this->glideUrl->getParams()['filt']);
    }

    public function testBlurFlattensOutOfRangeValues(): void
    {
        $this->glideUrl->blur(-999);
        $this->assertSame(0, $this->glideUrl->getParams()['blur']);

        $this->glideUrl->blur(999);
        $this->assertSame(100, $this->glideUrl->getParams()['blur']);
    }

    public function testPixelFlattensOutOfRangeValues(): void
    {
        $this->glideUrl->pixel(-999);
        $this->assertSame(1, $this->glideUrl->getParams()['pixel']);

        $this->glideUrl->pixel(9999);
        $this->assertSame(1000, $this->glideUrl->getParams()['pixel']);
    }

    public function testPixelRaisesZeroToOneBecauseGlideCannotPixelateByZero(): void
    {
        $this->glideUrl->pixel(0);
        $this->assertSame(1, $this->glideUrl->getParams()['pixel']);
    }

    #[TestWith([0])]
    #[TestWith([1])]
    #[TestWith([1000])]
    public function testPixelRendersThroughGlide(int $pixelation): void
    {
        $image = new GlideServer()->render($this->glideUrl->pixel($pixelation)->url());

        $this->assertSame([200, 100], [imagesx($image), imagesy($image)]);
    }

    public function testBlurWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->blur(40)->blur();
        $this->assertArrayNotHasKey('blur', $this->glideUrl->getParams());
    }

    public function testPixelWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->pixel(40)->pixel();
        $this->assertArrayNotHasKey('pixel', $this->glideUrl->getParams());
    }

    public function testPixelateWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->pixel(40)->pixelate();
        $this->assertArrayNotHasKey('pixel', $this->glideUrl->getParams());
    }

    public function testFiltThrowsExceptionIfInvalidParameterIsPassed(): void
    {
        $this->expectException(InvalidFilterException::class);
        $this->expectExceptionMessage('"foo" is not a Glide filter');

        $this->glideUrl->filt('foo');
    }

    public function testPixelateWritesThePixelKey(): void
    {
        $this->glideUrl->pixelate(45);
        $this->assertSame(['pixel' => 45], $this->glideUrl->getParams());
    }
}
