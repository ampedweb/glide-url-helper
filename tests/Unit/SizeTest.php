<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Exceptions\InvalidFitException;
use AmpedWeb\GlideUrl\Exceptions\InvalidSizeException;
use AmpedWeb\GlideUrl\Enums\Crop;
use AmpedWeb\GlideUrl\Enums\Fit;
use AmpedWeb\GlideUrl\Tests\TestCase;
use League\Glide\Manipulators\Size;

class SizeTest extends TestCase
{
    public function testFitRejectsInvalidInput(): void
    {
        $this->expectException(InvalidFitException::class);
        $this->expectExceptionMessage('"foo"');

        $this->glideUrl->fit('foo');
    }

    public function testFitSetsCorrectContainValue(): void
    {
        $this->glideUrl->fit(Fit::Contain);
        $this->assertSame('contain', $this->glideUrl->getParams()['fit']);
    }

    public function testFitSetsCorrectMaxValue(): void
    {
        $this->glideUrl->fit(Fit::Max);
        $this->assertSame('max', $this->glideUrl->getParams()['fit']);
    }

    public function testFitSetsCorrectFillMaxValue(): void
    {
        $this->glideUrl->fit(Fit::FillMax);
        $this->assertSame('fill-max', $this->glideUrl->getParams()['fit']);
    }

    public function testFitSetsCorrectFillValue(): void
    {
        $this->glideUrl->fit(Fit::Fill);
        $this->assertSame('fill', $this->glideUrl->getParams()['fit']);
    }

    public function testFitSetsCorrectStretchValue(): void
    {
        $this->glideUrl->fit(Fit::Stretch);
        $this->assertSame('stretch', $this->glideUrl->getParams()['fit']);
    }

    public function testFitAcceptsTheGlideValueAsAString(): void
    {
        $this->glideUrl->fit('crop');
        $this->assertSame('crop', $this->glideUrl->getParams()['fit']);
    }

    public function testFitStoresTheStringValueOfACase(): void
    {
        $this->glideUrl->fit(Fit::Crop);
        $this->assertSame('crop', $this->glideUrl->getParams()['fit']);
    }

    public function testFitAcceptsCoverWhichGlideReadsAsCover(): void
    {
        $this->glideUrl->fit('cover');

        $this->assertSame('cover', $this->glideUrl->getParams()['fit']);
        $this->assertSame('cover', (new Size())->setParams($this->glideUrl->getParams())->getFit());
    }

    public function testFitAcceptsACropPositionWhichGlideReadsAsCover(): void
    {
        $this->glideUrl->fit(Crop::TopLeft);

        $this->assertSame('crop-top-left', $this->glideUrl->getParams()['fit']);
        $this->assertSame('cover', (new Size())->setParams($this->glideUrl->getParams())->getFit());
    }

    public function testFitAcceptsTheGlideValueOfACropPosition(): void
    {
        $this->glideUrl->fit('crop-top-left');

        $this->assertSame('crop-top-left', $this->glideUrl->getParams()['fit']);
        $this->assertSame('cover', (new Size())->setParams($this->glideUrl->getParams())->getFit());
    }

    public function testFitWithNoArgumentRemovesAFitSetBefore(): void
    {
        $this->glideUrl->fit(Fit::Max)->fit();

        $this->assertArrayNotHasKey('fit', $this->glideUrl->getParams());
    }

    public function testALaterFitReplacesAnEarlierOne(): void
    {
        $this->glideUrl->fit(Fit::Max)->fit(Crop::Bottom);

        $this->assertSame('crop-bottom', $this->glideUrl->getParams()['fit']);
    }

    public function testFitIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->fit(Fit::Crop));
    }

    public function testWidthSetsCorrectValue(): void
    {
        $this->glideUrl->width(50);
        $this->assertSame(50, $this->glideUrl->getParams()['w']);

        $this->glideUrl->width();
        $this->assertArrayNotHasKey('w', $this->glideUrl->getParams());
    }

    public function testWidthRejectsZero(): void
    {
        $this->expectException(InvalidSizeException::class);
        $this->expectExceptionMessage('0 is not a Glide size');

        $this->glideUrl->width(0);
    }

    public function testWidthIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->width(50));
    }

    public function testHeightSetsCorrectValue(): void
    {
        $this->glideUrl->height(100);
        $this->assertSame(100, $this->glideUrl->getParams()['h']);

        $this->glideUrl->height();
        $this->assertArrayNotHasKey('h', $this->glideUrl->getParams());
    }

    public function testHeightRejectsANegative(): void
    {
        $this->expectException(InvalidSizeException::class);
        $this->expectExceptionMessage('-5 is not a Glide size');

        $this->glideUrl->height(-5);
    }

    public function testHeightIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->height(100));
    }

    public function testSizeSetsCorrectValues(): void
    {
        $this->glideUrl->size(320, 240);
        $this->assertSame(320, $this->glideUrl->getParams()['w']);
        $this->assertSame(240, $this->glideUrl->getParams()['h']);

        $this->glideUrl->size(null, 25);
        $this->assertArrayNotHasKey('w', $this->glideUrl->getParams());
        $this->assertSame(25, $this->glideUrl->getParams()['h']);

        $this->glideUrl->size(25);
        $this->assertArrayNotHasKey('h', $this->glideUrl->getParams());
        $this->assertSame(25, $this->glideUrl->getParams()['w']);
    }

    public function testSizeWithNoArgumentsRemovesBothSetBefore(): void
    {
        $this->glideUrl->size(320, 240)->size();

        $this->assertArrayNotHasKey('w', $this->glideUrl->getParams());
        $this->assertArrayNotHasKey('h', $this->glideUrl->getParams());
    }

    public function testSizeIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->size(320, 240));
    }

    public function testSizeLeavesTheWidthAsItWasWhenTheHeightIsRejected(): void
    {
        $this->glideUrl->width(7)->height(8);

        try {
            $this->glideUrl->size(5, 0);
            $this->fail('size(5, 0) did not throw.');
        } catch (InvalidSizeException) {
            $this->assertSame(['w' => 7, 'h' => 8], $this->glideUrl->getParams());
        }
    }

    public function testSizeKeepsTheWidthWhenOnlyARejectedHeightIsGiven(): void
    {
        $this->glideUrl->width(7);

        try {
            $this->glideUrl->size(null, -1);
            $this->fail('size(null, -1) did not throw.');
        } catch (InvalidSizeException) {
            $this->assertSame(['w' => 7], $this->glideUrl->getParams());
        }
    }
}
