<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Enums\Fit;
use AmpedWeb\GlideUrl\Exceptions\InvalidColourException;
use AmpedWeb\GlideUrl\Tests\Support\GlideServer;
use AmpedWeb\GlideUrl\Tests\TestCase;

class BackgroundTest extends TestCase
{

    public function testBgIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->bg('abc'));
    }

    public function testBgSetsCorrectValue(): void
    {
        $this->glideUrl->bg('def');
        $this->assertSame('DEF', $this->glideUrl->getParams()['bg']);
    }

    public function testBackgroundSetsCorrectValue(): void
    {
        $this->glideUrl->background('0123CDEF');
        $this->assertSame('0123CDEF', $this->glideUrl->getParams()['bg']);
    }

    public function testBgRejectsAColourGlideCannotReadAndNamesIt(): void
    {
        $this->expectException(InvalidColourException::class);
        $this->expectExceptionMessage('"nope"');

        $this->glideUrl->bg('nope');
    }

    public function testGlidePaintsAShortAlphaBackgroundBehindTheImage(): void
    {
        // Filling a 300x100 box pads the 200x100 source on both sides, and the background shows only there.
        $this->glideUrl->width(300)->height(100)->fit(Fit::Fill)->bg('5ABC');

        $image = new GlideServer()->render($this->glideUrl->url());
        $padding = imagecolorsforindex($image, (int) imagecolorat($image, 0, 50));

        // Glide repeats the three hex digits, so ABC is read as ABCABC, and the alpha digit 5 is half opacity,
        // 63 on GD's scale where 127 is transparent. A colour Glide cannot read leaves the padding transparent.
        $this->assertSame(['red' => 0xAB, 'green' => 0xCA, 'blue' => 0xBC, 'alpha' => 63], $padding);
    }

    public function testBgWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->bg('red')->bg();

        $this->assertArrayNotHasKey('bg', $this->glideUrl->getParams());
    }

    public function testBackgroundWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->background('red')->background();

        $this->assertArrayNotHasKey('bg', $this->glideUrl->getParams());
    }
}
