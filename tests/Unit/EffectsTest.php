<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Exceptions\InvalidFilterException;
use AmpedWeb\GlideUrl\Enums\Filter;
use AmpedWeb\GlideUrl\Tests\TestCase;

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
        $this->assertEquals(45, $this->glideUrl->getParams()['blur']);
    }

    public function testPixelSetsCorrectValues(): void
    {
        $this->glideUrl->pixel(995);
        $this->assertEquals(995, $this->glideUrl->getParams()['pixel']);
    }

    public function testFiltSetsCorrectValues(): void
    {
        $this->glideUrl->filt(Filter::Sepia);
        $this->assertEquals(Filter::Sepia->value, $this->glideUrl->getParams()['filt']);
    }

    public function testFilterParsesItsGlideValueIntoTheCase(): void
    {
        $this->assertSame(Filter::Greyscale, Filter::tryParse('greyscale'));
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

    public function testBlurFlattensOutOfRangeValues(): void
    {
        $this->glideUrl->blur(-999);
        $this->assertEquals(0, $this->glideUrl->getParams()['blur']);

        $this->glideUrl->blur(999);
        $this->assertEquals(100, $this->glideUrl->getParams()['blur']);
    }

    public function testPixelFlattensOutOfRangeValues(): void
    {
        $this->glideUrl->pixel(-999);
        $this->assertEquals(0, $this->glideUrl->getParams()['pixel']);

        $this->glideUrl->pixel(9999);
        $this->assertEquals(1000, $this->glideUrl->getParams()['pixel']);
    }

    public function testFiltThrowsExceptionIfInvalidParameterIsPassed(): void
    {
        $this->expectException(InvalidFilterException::class);

        $this->glideUrl->filt('foo');
    }

    public function testPixelateIsAliasOfPixel(): void
    {
        $this->assertSame($this->glideUrl->pixelate(45), $this->glideUrl->pixel(45));
    }

    public function testFilterIsAliasOfFilt(): void
    {
        $this->assertSame($this->glideUrl->filter(Filter::Sepia),
                          $this->glideUrl->filt(Filter::Sepia));
    }
}