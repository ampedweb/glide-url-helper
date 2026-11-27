<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Exceptions\InvalidFlipException;
use AmpedWeb\GlideUrl\Interfaces\Flip;
use AmpedWeb\GlideUrl\Tests\TestCase;

class FlipTest extends TestCase
{

    public function testFlipRejectsInvalidInput(): void
    {
        $invalidInput = 'foo';
        $this->expectException(InvalidFlipException::class);
        $this->glideUrl->flip($invalidInput);
    }

    public function testFlipSetsCorrectValueV(): void
    {
        $this->glideUrl->flip(Flip::VERTICAL);
        $this->assertEquals('v', $this->glideUrl->getParams()['flip']);
    }

    public function testFlipSetsCorrectValueH(): void
    {
        $this->glideUrl->flip(Flip::HORIZONTAL);
        $this->assertEquals('h', $this->glideUrl->getParams()['flip']);
    }

    public function testFlipSetsCorrectValueBoth(): void
    {
        $this->glideUrl->flip(Flip::BOTH);
        $this->assertEquals('both', $this->glideUrl->getParams()['flip']);
    }

    public function testFlipCanBeCleared(): void
    {
        $this->glideUrl->flip(Flip::BOTH)->flip();
        $this->assertArrayNotHasKey('flip', $this->glideUrl->getParams());
    }
}