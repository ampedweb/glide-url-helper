<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\FluentUrlBuilder;
use AmpedWeb\GlideUrl\Tests\Support\GlideServer;
use AmpedWeb\GlideUrl\Tests\TestCase;
use Closure;
use PHPUnit\Framework\Attributes\DataProvider;

class AdjustmentsTest extends TestCase
{

    public function testBriIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->bri(1));
    }

    public function testConIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->con(5));
    }

    public function testGamIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->gam(2.3));
    }

    public function testSharpIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->sharp(4));
    }

    public function testBriSetsCorrectValues(): void
    {
        $this->glideUrl->bri(4);
        $this->assertSame(4, $this->glideUrl->getParams()['bri']);
    }

    public function testConSetsCorrectValues(): void
    {
        $this->glideUrl->con(6);
        $this->assertSame(6, $this->glideUrl->getParams()['con']);
    }

    public function testGamSetsCorrectValues(): void
    {
        $this->glideUrl->gam(6.4);
        $this->assertSame(6.4, $this->glideUrl->getParams()['gam']);
    }

    public function testSharpSetsCorrectValues(): void
    {
        $this->glideUrl->sharp(45);
        $this->assertSame(45, $this->glideUrl->getParams()['sharp']);
    }

    public function testBriFlattensOutOfRangeValues(): void
    {
        $this->glideUrl->bri(-999);
        $this->assertSame(-100, $this->glideUrl->getParams()['bri']);

        $this->glideUrl->bri(999);
        $this->assertSame(100, $this->glideUrl->getParams()['bri']);
    }

    public function testConFlattensOutOfRangeValues(): void
    {
        $this->glideUrl->con(-999);
        $this->assertSame(-100, $this->glideUrl->getParams()['con']);

        $this->glideUrl->con(999);
        $this->assertSame(100, $this->glideUrl->getParams()['con']);
    }

    public function testGamFlattensOutOfRangeValues(): void
    {
        $this->glideUrl->gam(-5);
        $this->assertSame(0.1, $this->glideUrl->getParams()['gam']);

        $this->glideUrl->gam(999);
        $this->assertSame(9.99, $this->glideUrl->getParams()['gam']);
    }

    public function testSharpFlattensOutOfRangeValues(): void
    {
        $this->glideUrl->sharp(-999);
        $this->assertSame(0, $this->glideUrl->getParams()['sharp']);

        $this->glideUrl->sharp(999);
        $this->assertSame(100, $this->glideUrl->getParams()['sharp']);
    }

    public function testBriWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->bri(40)->bri();
        $this->assertArrayNotHasKey('bri', $this->glideUrl->getParams());
    }

    public function testConWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->con(40)->con();
        $this->assertArrayNotHasKey('con', $this->glideUrl->getParams());
    }

    public function testGamWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->gam(2.5)->gam();
        $this->assertArrayNotHasKey('gam', $this->glideUrl->getParams());
    }

    public function testSharpWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->sharp(40)->sharp();
        $this->assertArrayNotHasKey('sharp', $this->glideUrl->getParams());
    }

    public function testBrightnessWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->bri(40)->brightness();
        $this->assertArrayNotHasKey('bri', $this->glideUrl->getParams());
    }

    public function testContrastWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->con(40)->contrast();
        $this->assertArrayNotHasKey('con', $this->glideUrl->getParams());
    }

    public function testGammaWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->gam(2.5)->gamma();
        $this->assertArrayNotHasKey('gam', $this->glideUrl->getParams());
    }

    public function testSharpenWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->sharp(40)->sharpen();
        $this->assertArrayNotHasKey('sharp', $this->glideUrl->getParams());
    }

    public function testBrightnessWritesTheBriKey(): void
    {
        $this->glideUrl->brightness(45);
        $this->assertSame(['bri' => 45], $this->glideUrl->getParams());
    }

    public function testContrastWritesTheConKey(): void
    {
        $this->glideUrl->contrast(-45);
        $this->assertSame(['con' => -45], $this->glideUrl->getParams());
    }

    public function testGammaWritesTheGamKey(): void
    {
        $this->glideUrl->gamma(2.5);
        $this->assertSame(['gam' => 2.5], $this->glideUrl->getParams());
    }

    public function testSharpenWritesTheSharpKey(): void
    {
        $this->glideUrl->sharpen(45);
        $this->assertSame(['sharp' => 45], $this->glideUrl->getParams());
    }

    /**
     * Pins whether a no-argument call, which now removes the parameter, renders as the old default did. Blur lives
     * in HasEffects but is compared here so that the comparison is written once.
     *
     * @return array<string, array{Closure(FluentUrlBuilder): FluentUrlBuilder}>
     */
    public static function neutralValues(): array
    {
        return [
            'bri at 0' => [static fn (FluentUrlBuilder $builder): FluentUrlBuilder => $builder->bri(0)],
            'sharp at 0' => [static fn (FluentUrlBuilder $builder): FluentUrlBuilder => $builder->sharp(0)],
            'blur at 0' => [static fn (FluentUrlBuilder $builder): FluentUrlBuilder => $builder->blur(0)],
            'gam at 1.0' => [static fn (FluentUrlBuilder $builder): FluentUrlBuilder => $builder->gam(1.0)],
        ];
    }

    /**
     * @param Closure(FluentUrlBuilder): FluentUrlBuilder $applyNeutralValue
     */
    #[DataProvider('neutralValues')]
    public function testANeutralValueRendersPixelForPixelAsNoParameter(Closure $applyNeutralValue): void
    {
        $this->assertSame(0, $this->pixelsChangedBy($applyNeutralValue));
    }

    // The source pixel at (100, 50) is 0x808080. A value in the URL overrides the server's default, so removing
    // the parameter is not the same as sending its neutral value on a server that sets a default.
    public function testRemovingAParameterLetsAServerDefaultApply(): void
    {
        $server = new GlideServer(['bri' => 50]);

        $overridden = $server->render($this->glideUrl->bri(0)->url());
        $this->assertSame(0x808080, imagecolorat($overridden, 100, 50));

        $defaulted = $server->render($this->glideUrl->bri()->url());
        $this->assertNotSame(0x808080, imagecolorat($defaulted, 100, 50));
    }

    public function testAContrastOfZeroRendersDifferentlyFromNoContrast(): void
    {
        $changed = $this->pixelsChangedBy(static fn (FluentUrlBuilder $builder): FluentUrlBuilder => $builder->con(0));

        $this->assertGreaterThan(0, $changed);
    }

    /**
     * @param Closure(FluentUrlBuilder): FluentUrlBuilder $applyValue
     */
    private function pixelsChangedBy(Closure $applyValue): int
    {
        $server = new GlideServer();
        $without = $server->render($this->glideUrl->url());
        $with = $server->render($applyValue($this->glideUrl->clone())->url());

        $changed = 0;
        for ($x = 0; $x < imagesx($without); $x++) {
            for ($y = 0; $y < imagesy($without); $y++) {
                if (imagecolorat($with, $x, $y) !== imagecolorat($without, $x, $y)) {
                    $changed++;
                }
            }
        }

        return $changed;
    }

}
