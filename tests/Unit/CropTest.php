<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;


use AmpedWeb\GlideUrl\Exceptions\InvalidCropPositionException;
use AmpedWeb\GlideUrl\Enums\Crop;
use AmpedWeb\GlideUrl\Tests\TestCase;

class CropTest extends TestCase
{

    public function testCropIsFluent(): void
    {
        $this->assertEquals($this->glideUrl, $this->glideUrl->crop(20, 30));
    }

    public function testCropSetsCorrectValues(): void
    {
        $this->glideUrl->crop(100, 200);
        $this->assertEquals(100, $this->glideUrl->getParams()['w']);
        $this->assertEquals(200, $this->glideUrl->getParams()['h']);
        $this->assertEquals('crop', $this->glideUrl->getParams()['fit']);
    }

    public function testCropToPositionRejectsInvalidInput(): void
    {
        $invalidInput = 'foo';

        $this->expectException(InvalidCropPositionException::class);
        $this->glideUrl->cropToPosition(1, 2, $invalidInput);
    }

    public function testCropToPositionIsFluent(): void
    {
        $this->assertEquals($this->glideUrl, $this->glideUrl->cropToPosition(1, 2, Crop::BottomLeft));
    }
    
    public function testCropToPositionSetsCorrectValues(): void
    {
        $this->glideUrl->cropToPosition(100, 200, Crop::BottomLeft);
        $this->assertEquals('crop-bottom-left', $this->glideUrl->getParams()['fit']);
        $this->assertEquals(100, $this->glideUrl->getParams()['w']);
        $this->assertEquals(200, $this->glideUrl->getParams()['h']);
    }

    public function testCropParsesItsGlideValueIntoTheCase(): void
    {
        $this->assertSame(Crop::Centre, Crop::tryParse('crop-center'));
    }

    public function testCropToPositionAcceptsTheGlideValueAsAString(): void
    {
        $this->glideUrl->cropToPosition(100, 200, 'crop-bottom-left');
        $this->assertSame('crop-bottom-left', $this->glideUrl->getParams()['fit']);
    }

    public function testCropToFocalPointIsFluent(): void
    {
        $this->assertEquals($this->glideUrl, $this->glideUrl->cropToFocalPoint(100, 200, 30, 40));
    }

    public function testCropToFocalPointSetsCorrectUnzoomedValues(): void
    {
        $this->glideUrl->cropToFocalPoint(100, 200, 30, 40);
        $this->assertEquals(100, $this->glideUrl->getParams()['w']);
        $this->assertEquals(200, $this->glideUrl->getParams()['h']);
        $this->assertEquals('crop-30-40', $this->glideUrl->getParams()['fit']);
    }

    public function testCropToFocalPointSetsCorrectZoomedValues(): void
    {
        $this->glideUrl->cropToFocalPoint(100, 200, 30, 40, 50);
        $this->assertEquals(100, $this->glideUrl->getParams()['w']);
        $this->assertEquals(200, $this->glideUrl->getParams()['h']);
        $this->assertEquals('crop-30-40-50', $this->glideUrl->getParams()['fit']);
    }

    public function testCropToFocalPointClampsZoomValue(): void
    {
        $this->glideUrl->cropToFocalPoint(100, 200, 30, 40, 500);

        $this->assertEquals(100, $this->glideUrl->getParams()['w']);
        $this->assertEquals(200, $this->glideUrl->getParams()['h']);
        $this->assertEquals('crop-30-40-100', $this->glideUrl->getParams()['fit']);

        $this->glideUrl->cropToFocalPoint(100, 200, 30, 40, -500);

        $this->assertEquals(100, $this->glideUrl->getParams()['w']);
        $this->assertEquals(200, $this->glideUrl->getParams()['h']);
        $this->assertEquals('crop-30-40-1', $this->glideUrl->getParams()['fit']);
    }

    public function testCropToBoundingBoxIsFluent(): void
    {
        $this->assertEquals($this->glideUrl, $this->glideUrl->cropToBoundingBox(10, 20, 30, 40));
    }

    public function testCropToBoundingBoxSetsCorrectValues(): void
    {
        $this->glideUrl->cropToBoundingBox(10, 20, 30, 40);

        $this->assertEquals('10,20,30,40', $this->glideUrl->getParams()['crop']);
    }
}