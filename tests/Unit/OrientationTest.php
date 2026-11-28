<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Enums\Rotate;
use AmpedWeb\GlideUrl\Exceptions\InvalidOrientationException;
use AmpedWeb\GlideUrl\Tests\TestCase;

class OrientationTest extends TestCase
{

    public function testOrientationRejectsInvalidInputNamingIt(): void
    {
        $this->expectException(InvalidOrientationException::class);
        $this->expectExceptionMessage('"foo" is not a Glide orientation');

        $this->glideUrl->orientation('foo');
    }

    public function testOrientationIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->orientation(Rotate::Auto));
    }

    public function testOrientationSetsCorrectValueAuto(): void
    {
        $this->glideUrl->orientation(Rotate::Auto);
        $this->assertSame('auto', $this->glideUrl->getParams()['or']);
    }

    public function testOrientationSetsCorrectValue0(): void
    {
        $this->glideUrl->orientation(Rotate::R0);
        $this->assertSame('0', $this->glideUrl->getParams()['or']);
    }

    public function testOrientationSetsCorrectValue90(): void
    {
        $this->glideUrl->orientation(Rotate::R90);
        $this->assertSame('90', $this->glideUrl->getParams()['or']);
    }

    public function testOrientationSetsCorrectValue180(): void
    {
        $this->glideUrl->orientation(Rotate::R180);
        $this->assertSame('180', $this->glideUrl->getParams()['or']);
    }

    public function testOrientationSetsCorrectValue270(): void
    {
        $this->glideUrl->orientation(Rotate::R270);
        $this->assertSame('270', $this->glideUrl->getParams()['or']);
    }

    public function testOrientationAcceptsDocumentedIntegersAndStoresThemAsStrings(): void
    {
        foreach ([0 => '0', 90 => '90', 180 => '180', 270 => '270'] as $degrees => $expected) {
            $this->glideUrl->orientation($degrees);
            $this->assertSame($expected, $this->glideUrl->getParams()['or']);
        }
    }

    public function testOrientationAcceptsDocumentedStrings(): void
    {
        foreach (['auto', '0', '90', '180', '270'] as $orientation) {
            $this->glideUrl->orientation($orientation);
            $this->assertSame($orientation, $this->glideUrl->getParams()['or']);
        }
    }

    public function testOrientationRejectsAnUnsupportedIntegerNamingIt(): void
    {
        $this->expectException(InvalidOrientationException::class);
        $this->expectExceptionMessage('"45" is not a Glide orientation');

        $this->glideUrl->orientation(45);
    }

    public function testALaterOrientationReplacesAnEarlierOne(): void
    {
        $this->glideUrl->orientation(Rotate::R90)->orientation(Rotate::R180);
        $this->assertSame('180', $this->glideUrl->getParams()['or']);
    }

    public function testOrientationCanBeRemoved(): void
    {
        $this->glideUrl->orientation(Rotate::R270)->orientation();
        $this->assertArrayNotHasKey('or', $this->glideUrl->getParams());
    }
}
