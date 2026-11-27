<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;


use AmpedWeb\GlideUrl\Enums\Rotate;
use AmpedWeb\GlideUrl\Exceptions\InvalidOrientationException;
use AmpedWeb\GlideUrl\FluentUrlBuilder;
use AmpedWeb\GlideUrl\Tests\TestCase;

class OrientationTest extends TestCase
{

    public function testOrientationRejectsInvalidInput(): void
    {
        $invalidInput = 'foo';

        $this->expectException(InvalidOrientationException::class);
        $this->glideUrl->orientation($invalidInput);
    }

    public function testOrientationIsFluent(): void
    {
        $glideUrl = $this->glideUrl->orientation(FluentUrlBuilder::$ORIENTATION_AUTO);
        $this->assertEquals($this->glideUrl, $glideUrl);
    }

    public function testOrientationSetsCorrectValueAuto(): void
    {
        $this->glideUrl->orientation(FluentUrlBuilder::$ORIENTATION_AUTO);
        $this->assertEquals('auto', $this->glideUrl->getParams()['or']);
    }

    public function testOrientationSetsCorrectValue0(): void
    {
        $this->glideUrl->orientation(FluentUrlBuilder::$ORIENTATION_0);
        $this->assertEquals('0', $this->glideUrl->getParams()['or']);
    }

    public function testOrientationSetsCorrectValue90(): void
    {
        $this->glideUrl->orientation(FluentUrlBuilder::$ORIENTATION_90);
        $this->assertEquals('90', $this->glideUrl->getParams()['or']);
    }

    public function testOrientationSetsCorrectValue180(): void
    {
        $this->glideUrl->orientation(FluentUrlBuilder::$ORIENTATION_180);
        $this->assertEquals('180', $this->glideUrl->getParams()['or']);
    }

    public function testOrientationSetsCorrectValue270(): void
    {
        $this->glideUrl->orientation(FluentUrlBuilder::$ORIENTATION_270);
        $this->assertEquals('270', $this->glideUrl->getParams()['or']);
    }

    public function testOrientationAcceptsDocumentedIntegersAndStoresThemAsStrings(): void
    {
        foreach ([0 => '0', 90 => '90', 180 => '180', 270 => '270'] as $degrees => $expected) {
            $this->glideUrl->orientation($degrees);
            $this->assertSame($expected, $this->glideUrl->getParams()['or']);
        }
    }

    public function testRotateParsesItsGlideValueIntoTheCase(): void
    {
        $this->assertSame(Rotate::R90, Rotate::tryParse('90'));
    }

    public function testOrientationStoresTheStringValueOfACase(): void
    {
        $this->glideUrl->orientation(Rotate::Auto);
        $this->assertSame('auto', $this->glideUrl->getParams()['or']);
    }

    public function testOrientationStoresTheStringValueOfANumericCase(): void
    {
        $this->glideUrl->orientation(Rotate::R90);
        $this->assertSame('90', $this->glideUrl->getParams()['or']);
    }

    public function testOrientationRejectsAnUnsupportedInteger(): void
    {
        $this->expectException(InvalidOrientationException::class);
        $this->glideUrl->orientation(45);
    }

    public function testOrientationCanBeRemoved(): void
    {
        $this->glideUrl->orientation(FluentUrlBuilder::$ORIENTATION_270)->orientation();
        $this->assertArrayNotHasKey('or', $this->glideUrl->getParams());
    }
}