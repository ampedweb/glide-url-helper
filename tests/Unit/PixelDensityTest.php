<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;



use AmpedWeb\GlideUrl\Tests\TestCase;

class PixelDensityTest extends TestCase
{

    public function testDprIsFluent(): void
    {
        $this->assertEquals($this->glideUrl, $this->glideUrl->dpr(1));
    }

    public function testDprSetsCorrectValue(): void
    {
        $this->glideUrl->dpr(4);
        $this->assertEquals(4, $this->glideUrl->getParams()['dpr']);
    }

    public function testDprFlattensMinimumValue(): void
    {
        $this->glideUrl->dpr(0);
        $this->assertEquals(1, $this->glideUrl->getParams()['dpr']);
    }

    public function testDprFlattensMaximumValue(): void
    {
        $this->glideUrl->dpr(9);
        $this->assertEquals(8, $this->glideUrl->getParams()['dpr']);
    }
}