<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Tests\TestCase;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use League\Glide\Manipulators\Size;

class PixelDensityTest extends TestCase
{

    public function testDprIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->dpr(1));
    }

    public function testDprSetsCorrectValue(): void
    {
        $this->glideUrl->dpr(4);
        $this->assertSame(4, $this->glideUrl->getParams()['dpr']);
    }

    public function testDprFlattensMinimumValue(): void
    {
        $this->glideUrl->dpr(0);
        $this->assertSame(1, $this->glideUrl->getParams()['dpr']);
    }

    public function testDprKeepsAFractionalRatioThatGlideReads(): void
    {
        $this->glideUrl->dpr(1.5);

        $this->assertSame(1.5, $this->glideUrl->getParams()['dpr']);
        $this->assertSame(1.5, (new Size())->setParams($this->glideUrl->getParams())->getDpr());
    }

    public function testGlideAppliesTheRatioToTheImageSizeWhenNoWidthOrHeightIsSet(): void
    {
        $image = ImageManager::usingDriver(Driver::class)->createImage(200, 100);

        $resized = (new Size())->setParams($this->glideUrl->dpr(2)->getParams())->run($image);

        $this->assertSame([400, 200], [$resized->width(), $resized->height()]);
    }

    public function testDprWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->dpr(4)->dpr();

        $this->assertArrayNotHasKey('dpr', $this->glideUrl->getParams());
    }

    public function testDprFlattensMaximumValue(): void
    {
        $this->glideUrl->dpr(9);
        $this->assertSame(8, $this->glideUrl->getParams()['dpr']);
    }

    public function testALaterDprReplacesAnEarlierOne(): void
    {
        $this->glideUrl->dpr(5)->dpr(2);

        $this->assertSame(2, $this->glideUrl->getParams()['dpr']);
    }

    public function testDprTreatsNotANumberAsTheMinimum(): void
    {
        $this->glideUrl->dpr(NAN);

        $this->assertSame(1, $this->glideUrl->getParams()['dpr']);
    }
}
