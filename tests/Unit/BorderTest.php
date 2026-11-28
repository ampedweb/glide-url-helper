<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Exceptions\InvalidBorderMethodException;
use AmpedWeb\GlideUrl\Exceptions\InvalidColourException;
use AmpedWeb\GlideUrl\Exceptions\InvalidDimensionException;
use AmpedWeb\GlideUrl\Enums\Border;
use AmpedWeb\GlideUrl\Tests\Support\GlideServer;
use AmpedWeb\GlideUrl\Tests\TestCase;
use Intervention\Image\Exceptions\InvalidArgumentException;

class BorderTest extends TestCase
{

    public function testBorderIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->border(1, 'gray', Border::Overlay));
    }

    public function testBorderThrowsInvalidBorderMethodExceptionWhenPassedAnInvalidMethodParameter(): void
    {
        $this->expectException(InvalidBorderMethodException::class);
        $this->expectExceptionMessage(
            '"foo" is not a Glide border method: expected one of "overlay", "shrink", "expand".',
        );

        $this->glideUrl->border(1, 'green', 'foo');
    }

    public function testBorderSetsTheCorrectMethodValue(): void
    {
        $this->glideUrl->border(1, '000000', Border::Overlay);
        $this->assertSame(
            sprintf('%s,%s,%s', 1, '000000', Border::Overlay->value),
            $this->glideUrl->getParams()['border']
        );
    }

    public function testBorderRejectsAHexAlphaDigitThatGlideCannotRead(): void
    {
        $this->expectException(InvalidColourException::class);

        $this->glideUrl->border(8, 'afff');
    }

    public function testBorderRejectsANegativeWidth(): void
    {
        $this->expectException(InvalidDimensionException::class);

        $this->glideUrl->border(-5, 'red');
    }

    public function testBorderRejectsAWidthThatIsNotADimensionAndNamesIt(): void
    {
        $this->expectException(InvalidDimensionException::class);
        $this->expectExceptionMessage('"x"');

        $this->glideUrl->border('x', 'red');
    }

    public function testBorderWithNoArgumentRemovesAValueSetBefore(): void
    {
        $this->glideUrl->border(5, 'red')->border();

        $this->assertArrayNotHasKey('border', $this->glideUrl->getParams());
    }

    public function testBorderWithAWidthAndNoColourThrows(): void
    {
        $this->expectException(InvalidColourException::class);
        $this->expectExceptionMessage('A border of width "8" needs a colour.');

        $this->glideUrl->border(8);
    }

    public function testBorderWithAColourAndNoWidthThrows(): void
    {
        $this->expectException(InvalidDimensionException::class);
        $this->expectExceptionMessage('A border of colour "red" needs a width.');

        $this->glideUrl->border(null, 'red');
    }

    public function testARejectedBorderWithNoWidthLeavesTheBuilderAsItWas(): void
    {
        $this->glideUrl->border(5, 'red');

        try {
            $this->glideUrl->border(colour: 'blue');
            $this->fail("border(colour: 'blue') did not throw.");
        } catch (InvalidDimensionException) {
            $this->assertSame(['border' => '5,red,overlay'], $this->glideUrl->getParams());
        }
    }

    // The harness source is 200x100, so half its shorter side is 50.
    public function testGlideRendersAShrinkBorderNarrowerThanHalfTheShorterSide(): void
    {
        $image = new GlideServer()->render($this->glideUrl->border(49, 'red', Border::Shrink)->url());

        // An expand border enlarges the canvas, and an overlay border leaves the corner pixel unpainted, so the
        // size and these two pixels together show that the image was shrunk inside a 49 pixel border.
        $this->assertSame([200, 100], [imagesx($image), imagesy($image)]);
        $this->assertSame(0xFF0000, imagecolorat($image, 0, 0));
        $this->assertNotSame(0xFF0000, imagecolorat($image, 49, 49));
    }

    public function testGlideFailsOnAShrinkBorderOfHalfTheShorterSide(): void
    {
        $url = $this->glideUrl->border(50, 'red', Border::Shrink)->url();

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid target size 100x0');

        new GlideServer()->render($url);
    }

    public function testBorderStoresTheStringValueOfACase(): void
    {
        $this->glideUrl->border(1, '000000', Border::Expand);
        $this->assertSame('1,000000,expand', $this->glideUrl->getParams()['border']);
    }

    public function testBorderAcceptsTheGlideValueAsAString(): void
    {
        $this->glideUrl->border(1, '000000', 'expand');
        $this->assertSame('1,000000,expand', $this->glideUrl->getParams()['border']);
    }

    public function testBorderDefaultsToOverlay(): void
    {
        $this->glideUrl->border(1, '000000');
        $this->assertSame('1,000000,overlay', $this->glideUrl->getParams()['border']);
    }

    public function testBorderSetsTheCorrectWidthValue(): void
    {
        $this->glideUrl->border(5, '000000');
        $this->assertSame(
            sprintf('%s,%s,%s', 5, '000000', Border::Overlay->value),
            $this->glideUrl->getParams()['border']
        );

        $this->glideUrl->border('8w', 'fff');
        $this->assertSame(
            sprintf('%s,%s,%s', '8w', 'FFF', Border::Overlay->value),
            $this->glideUrl->getParams()['border']
        );
    }

    public function testBorderSetsTheCorrectColourValue(): void
    {
        $this->glideUrl->border(5, 'fff');
        $this->assertSame(
            sprintf('%s,%s,%s', 5, 'FFF', Border::Overlay->value),
            $this->glideUrl->getParams()['border']
        );

        $this->glideUrl->border(12, 'abcdef');
        $this->assertSame(
            sprintf('%s,%s,%s', 12, 'ABCDEF', Border::Overlay->value),
            $this->glideUrl->getParams()['border']
        );

        $this->glideUrl->border(20, '12abcdef');
        $this->assertSame(
            sprintf('%s,%s,%s', 20, '12ABCDEF', Border::Overlay->value),
            $this->glideUrl->getParams()['border']
        );
    }
}