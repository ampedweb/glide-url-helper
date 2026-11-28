<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Exceptions\InvalidFlipException;
use AmpedWeb\GlideUrl\Enums\Flip;
use AmpedWeb\GlideUrl\Tests\TestCase;

class FlipTest extends TestCase
{

    public function testFlipRejectsInvalidInputNamingIt(): void
    {
        $this->expectException(InvalidFlipException::class);
        $this->expectExceptionMessage('"foo" is not a Glide flip');

        $this->glideUrl->flip('foo');
    }

    public function testFlipIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->flip(Flip::Vertical));
    }

    public function testFlipSetsCorrectValueV(): void
    {
        $this->glideUrl->flip(Flip::Vertical);
        $this->assertSame('v', $this->glideUrl->getParams()['flip']);
    }

    public function testFlipSetsCorrectValueH(): void
    {
        $this->glideUrl->flip(Flip::Horizontal);
        $this->assertSame('h', $this->glideUrl->getParams()['flip']);
    }

    public function testFlipSetsCorrectValueBoth(): void
    {
        $this->glideUrl->flip(Flip::Both);
        $this->assertSame('both', $this->glideUrl->getParams()['flip']);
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

    public function testALaterFlipReplacesAnEarlierOne(): void
    {
        $this->glideUrl->flip(Flip::Horizontal)->flip(Flip::Vertical);
        $this->assertSame('v', $this->glideUrl->getParams()['flip']);
    }

    public function testFlipCanBeCleared(): void
    {
        $this->glideUrl->flip(Flip::Both)->flip();
        $this->assertArrayNotHasKey('flip', $this->glideUrl->getParams());
    }
}
