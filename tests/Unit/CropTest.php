<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Exceptions\InvalidCropException;
use AmpedWeb\GlideUrl\Exceptions\InvalidCropPositionException;
use AmpedWeb\GlideUrl\Exceptions\InvalidSizeException;
use AmpedWeb\GlideUrl\Enums\Crop;
use AmpedWeb\GlideUrl\Enums\Fit;
use AmpedWeb\GlideUrl\Tests\Support\GlideServer;
use AmpedWeb\GlideUrl\Tests\TestCase;

class CropTest extends TestCase
{
    public function testCropIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->crop(20, 30));
    }

    public function testCropSetsCorrectValues(): void
    {
        $this->glideUrl->crop(100, 200);
        $this->assertSame(100, $this->glideUrl->getParams()['w']);
        $this->assertSame(200, $this->glideUrl->getParams()['h']);
        $this->assertSame('crop', $this->glideUrl->getParams()['fit']);
    }

    public function testALaterCropReplacesAnEarlierOne(): void
    {
        $this->glideUrl->fit(Fit::Max)->crop(100, 200)->crop(30, 40);

        $this->assertSame(30, $this->glideUrl->getParams()['w']);
        $this->assertSame(40, $this->glideUrl->getParams()['h']);
        $this->assertSame('crop', $this->glideUrl->getParams()['fit']);
    }

    public function testCropRejectsANegativeWidth(): void
    {
        $this->expectException(InvalidSizeException::class);
        $this->expectExceptionMessage('-1 is not a Glide size');

        $this->glideUrl->crop(-1, 5);
    }

    public function testCropToPositionRejectsAZeroHeight(): void
    {
        $this->expectException(InvalidSizeException::class);

        $this->glideUrl->cropToPosition(10, 0, Crop::Top);
    }

    public function testCropToPositionRejectsInvalidInput(): void
    {
        $invalidInput = 'foo';

        $this->expectException(InvalidCropPositionException::class);
        $this->expectExceptionMessage(
            '"foo" is not a Glide crop position: expected one of "crop-top-left", "crop-top", "crop-top-right", '
            . '"crop-left", "crop-center", "crop-right", "crop-bottom-left", "crop-bottom", "crop-bottom-right".',
        );

        $this->glideUrl->cropToPosition(1, 2, $invalidInput);
    }

    public function testCropToPositionIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->cropToPosition(1, 2, Crop::BottomLeft));
    }

    public function testCropToPositionSetsCorrectValues(): void
    {
        $this->glideUrl->cropToPosition(100, 200, Crop::BottomLeft);
        $this->assertSame('crop-bottom-left', $this->glideUrl->getParams()['fit']);
        $this->assertSame(100, $this->glideUrl->getParams()['w']);
        $this->assertSame(200, $this->glideUrl->getParams()['h']);
    }

    public function testCropToPositionAcceptsTheGlideValueAsAString(): void
    {
        $this->glideUrl->cropToPosition(100, 200, 'crop-bottom-left');
        $this->assertSame('crop-bottom-left', $this->glideUrl->getParams()['fit']);
    }

    public function testCropToFocalPointRejectsAZeroWidth(): void
    {
        $this->expectException(InvalidSizeException::class);

        $this->glideUrl->cropToFocalPoint(0, 50, 50, 50);
    }

    public function testCropToFocalPointClampsANegativeFocalPointToAUrlGlideRenders(): void
    {
        $this->glideUrl->cropToFocalPoint(50, 50, -5, 40);

        $this->assertSame('crop-0-40', $this->glideUrl->getParams()['fit']);

        $image = new GlideServer()->render($this->glideUrl->url());
        $this->assertSame([50, 50], [imagesx($image), imagesy($image)]);
    }

    public function testCropToFocalPointClampsAFocalPointAboveOneHundred(): void
    {
        $this->glideUrl->cropToFocalPoint(10, 10, 30, 150);

        $this->assertSame('crop-30-100', $this->glideUrl->getParams()['fit']);
    }

    public function testCropToFocalPointRejectsAZoomThatIsNotANumber(): void
    {
        $this->expectException(InvalidCropException::class);
        $this->expectExceptionMessage('NAN');

        $this->glideUrl->cropToFocalPoint(10, 10, 50, 50, NAN);
    }

    public function testCropToFocalPointIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->cropToFocalPoint(100, 200, 30, 40));
    }

    public function testCropToFocalPointSetsCorrectUnzoomedValues(): void
    {
        $this->glideUrl->cropToFocalPoint(100, 200, 30, 40);
        $this->assertSame(100, $this->glideUrl->getParams()['w']);
        $this->assertSame(200, $this->glideUrl->getParams()['h']);
        $this->assertSame('crop-30-40', $this->glideUrl->getParams()['fit']);
    }

    public function testCropToFocalPointSetsCorrectZoomedValues(): void
    {
        $this->glideUrl->cropToFocalPoint(100, 200, 30, 40, 50);
        $this->assertSame(100, $this->glideUrl->getParams()['w']);
        $this->assertSame(200, $this->glideUrl->getParams()['h']);
        $this->assertSame('crop-30-40-50', $this->glideUrl->getParams()['fit']);
    }

    public function testCropToFocalPointClampsZoomValue(): void
    {
        $this->glideUrl->cropToFocalPoint(100, 200, 30, 40, 500);

        $this->assertSame(100, $this->glideUrl->getParams()['w']);
        $this->assertSame(200, $this->glideUrl->getParams()['h']);
        $this->assertSame('crop-30-40-100', $this->glideUrl->getParams()['fit']);

        $this->glideUrl->cropToFocalPoint(100, 200, 30, 40, -500);

        $this->assertSame(100, $this->glideUrl->getParams()['w']);
        $this->assertSame(200, $this->glideUrl->getParams()['h']);
        $this->assertSame('crop-30-40-1', $this->glideUrl->getParams()['fit']);
    }

    public function testCropToBoundingBoxRejectsAZeroWidth(): void
    {
        $this->expectException(InvalidSizeException::class);

        $this->glideUrl->cropToBoundingBox(0, 20, 30, 40);
    }

    public function testCropToBoundingBoxWithNoArgumentsRemovesACropSetBefore(): void
    {
        $this->glideUrl->cropToBoundingBox(10, 20, 30, 40)->cropToBoundingBox();

        $this->assertArrayNotHasKey('crop', $this->glideUrl->getParams());
    }

    public function testCropToBoundingBoxRejectsAPartialBox(): void
    {
        $this->expectException(InvalidCropException::class);
        $this->expectExceptionMessage('"10,20,30,null"');

        $this->glideUrl->cropToBoundingBox(10, 20, 30);
    }

    public function testCropToBoundingBoxIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->cropToBoundingBox(10, 20, 30, 40));
    }

    public function testCropToBoundingBoxSetsCorrectValues(): void
    {
        $this->glideUrl->cropToBoundingBox(10, 20, 30, 40);

        $this->assertSame('10,20,30,40', $this->glideUrl->getParams()['crop']);
    }

    public function testCropLeavesEveryParameterAsItWasWhenTheHeightIsRejected(): void
    {
        $this->glideUrl->crop(7, 8);

        try {
            $this->glideUrl->crop(10, 0);
            $this->fail('crop(10, 0) did not throw.');
        } catch (InvalidSizeException) {
            $this->assertSame(['w' => 7, 'h' => 8, 'fit' => 'crop'], $this->glideUrl->getParams());
        }
    }

    public function testCropToFocalPointClampsBothOffsetsAtBothEnds(): void
    {
        $this->glideUrl->cropToFocalPoint(50, 50, 150, -5);
        $this->assertSame('crop-100-0', $this->glideUrl->getParams()['fit']);

        $this->glideUrl->cropToFocalPoint(50, 50, -5, 150);
        $this->assertSame('crop-0-100', $this->glideUrl->getParams()['fit']);
    }

    public function testCropToBoundingBoxRejectsAZeroHeight(): void
    {
        $this->expectException(InvalidSizeException::class);

        $this->glideUrl->cropToBoundingBox(10, 0, 30, 40);
    }

    public function testCropToBoundingBoxRejectsANegativeXAndNamesTheBox(): void
    {
        $this->expectException(InvalidCropException::class);
        $this->expectExceptionMessage(
            '"50,50,-1,10" is not a Glide bounding box: expected an x and a y of zero or more.',
        );

        $this->glideUrl->cropToBoundingBox(50, 50, -1, 10);
    }

    public function testCropToBoundingBoxRejectsANegativeYAndNamesTheBox(): void
    {
        $this->expectException(InvalidCropException::class);
        $this->expectExceptionMessage(
            '"50,50,10,-1" is not a Glide bounding box: expected an x and a y of zero or more.',
        );

        $this->glideUrl->cropToBoundingBox(50, 50, 10, -1);
    }

    public function testCropToBoundingBoxReportsAnInvalidSizeBeforeANegativeOffset(): void
    {
        $this->expectException(InvalidSizeException::class);

        $this->glideUrl->cropToBoundingBox(0, 50, -1, 10);
    }

    public function testCropToBoundingBoxAcceptsAnOffsetOfZero(): void
    {
        $this->glideUrl->cropToBoundingBox(50, 50, 0, 0);

        $this->assertSame(['crop' => '50,50,0,0'], $this->glideUrl->getParams());
    }

    public function testARejectedBoundingBoxOffsetLeavesAnEarlierCropInPlace(): void
    {
        $this->glideUrl->cropToBoundingBox(10, 20, 30, 40);

        try {
            $this->glideUrl->cropToBoundingBox(50, 50, -1, 10);
            $this->fail('cropToBoundingBox(50, 50, -1, 10) did not throw.');
        } catch (InvalidCropException) {
            $this->assertSame(['crop' => '10,20,30,40'], $this->glideUrl->getParams());
        }
    }
}
