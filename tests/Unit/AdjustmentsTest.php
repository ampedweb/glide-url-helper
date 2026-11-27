<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Tests\TestCase;

class AdjustmentsTest extends TestCase
{

    public function testBriIsFluent(): void
    {
        $this->assertEquals($this->glideUrl, $this->glideUrl->bri(1));
    }

    public function testConIsFluent(): void
    {
        $this->assertEquals($this->glideUrl, $this->glideUrl->con(5));
    }

    public function testGamIsFluent(): void
    {
        $this->assertEquals($this->glideUrl, $this->glideUrl->gam(2.3));
    }

    public function testSharpIsFluent(): void
    {
        $this->assertEquals($this->glideUrl, $this->glideUrl->sharp(4));
    }

    public function testBriSetsCorrectValues(): void
    {
        $this->glideUrl->bri(4);
        $this->assertEquals(4, $this->glideUrl->getParams()['bri']);
    }

    public function testConSetsCorrectValues(): void
    {
        $this->glideUrl->con(6);
        $this->assertEquals(6, $this->glideUrl->getParams()['con']);
    }

    public function testGamSetsCorrectValues(): void
    {
        $this->glideUrl->gam(6.4);
        $this->assertEquals(6.4, $this->glideUrl->getParams()['gam']);
    }

    public function testSharpSetsCorrectValues(): void
    {
        $this->glideUrl->sharp(45);
        $this->assertEquals(45, $this->glideUrl->getParams()['sharp']);
    }

    public function testBriFlattensOutOfRangeValues(): void
    {
        $this->glideUrl->bri(-999);
        $this->assertEquals(-100, $this->glideUrl->getParams()['bri']);

        $this->glideUrl->bri(999);
        $this->assertEquals(100, $this->glideUrl->getParams()['bri']);
    }

    public function testConFlattensOutOfRangeValues(): void
    {
        $this->glideUrl->con(-999);
        $this->assertEquals(-100, $this->glideUrl->getParams()['con']);

        $this->glideUrl->con(999);
        $this->assertEquals(100, $this->glideUrl->getParams()['con']);
    }

    public function testGamFlattensOutOfRangeValues(): void
    {
        $this->glideUrl->gam(-5);
        $this->assertEquals(0.1, $this->glideUrl->getParams()['gam']);

        $this->glideUrl->gam(999);
        $this->assertEquals(9.99, $this->glideUrl->getParams()['gam']);
    }

    public function testSharpFlattensOutOfRangeValues(): void
    {
        $this->glideUrl->sharp(-999);
        $this->assertEquals(0, $this->glideUrl->getParams()['sharp']);

        $this->glideUrl->sharp(999);
        $this->assertEquals(100, $this->glideUrl->getParams()['sharp']);
    }

    public function testBrightnessIsAnAliasOfBri(): void
    {
        $this->assertSame($this->glideUrl->brightness(45), $this->glideUrl->bri(45));
    }

    public function testContrastIsAnAliasOfCon(): void
    {
        $this->assertSame($this->glideUrl->contrast(45), $this->glideUrl->con(45));
    }

    public function testGammaIsAnAliasOfGam(): void
    {
        $this->assertSame($this->glideUrl->gamma(45), $this->glideUrl->gam(45));
    }

    public function testSharpenIsAnAliasOfSharp(): void
    {
        $this->assertSame($this->glideUrl->sharpen(45), $this->glideUrl->sharp(45));
    }

}