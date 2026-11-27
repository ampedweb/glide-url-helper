<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Exceptions\InvalidFlipException;
use AmpedWeb\GlideUrl\Enums\Flip;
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
        $this->glideUrl->flip(Flip::Vertical);
        $this->assertEquals('v', $this->glideUrl->getParams()['flip']);
    }

    public function testFlipSetsCorrectValueH(): void
    {
        $this->glideUrl->flip(Flip::Horizontal);
        $this->assertEquals('h', $this->glideUrl->getParams()['flip']);
    }

    public function testFlipSetsCorrectValueBoth(): void
    {
        $this->glideUrl->flip(Flip::Both);
        $this->assertEquals('both', $this->glideUrl->getParams()['flip']);
    }

    public function testFlipParsesItsGlideValueIntoTheCase(): void
    {
        $this->assertSame(Flip::Vertical, Flip::tryParse('v'));
    }

    public function testFlipAcceptsTheGlideValueAsAString(): void
    {
        $this->glideUrl->flip('h');
        $this->assertSame('h', $this->glideUrl->getParams()['flip']);
    }

    public function testFlipAcceptsTheVerticalGlideValueAsAString(): void
    {
        $this->glideUrl->flip('v');
        $this->assertSame('v', $this->glideUrl->getParams()['flip']);
    }

    public function testFlipCanBeCleared(): void
    {
        $this->glideUrl->flip(Flip::Both)->flip();
        $this->assertArrayNotHasKey('flip', $this->glideUrl->getParams());
    }
}