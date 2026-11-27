<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidCropPositionException;
use AmpedWeb\GlideUrl\Enums\Crop;

/**
 * This trait exposes image cropping functionality.
 *
 * @link     https://glide.thephpleague.com/1.0/api/crop/
 * @package AmpedWeb\GlideUrl\Can
 */
trait HasCrop
{
    /**
     * Resizes the image to fill the width and height boundaries.  Crops any excess image data.
     *
     * The resulting image will match the width and height constraints without distorting the image.
     *
     * This is the equivalent of `fit=crop`
     */
    public function crop(int $width, int $height): static
    {
        $this->buildParams['w'] = $width;
        $this->buildParams['h'] = $height;
        $this->buildParams['fit'] = 'crop';

        return $this;
    }

    /**
     * Crop and specify the crop position.
     *
     * Default is `crop-center` and is the same as crop.
     *
     * @param Crop|string $position A Crop case, or its value as a string:
     *                              - Crop::TopLeft ('crop-top-left'),
     *                              - Crop::Top ('crop-top'),
     *                              - Crop::TopRight ('crop-top-right'),
     *                              - Crop::Left ('crop-left'),
     *                              - Crop::Centre ('crop-center'),
     *                              - Crop::Right ('crop-right'),
     *                              - Crop::BottomLeft ('crop-bottom-left'),
     *                              - Crop::Bottom ('crop-bottom'),
     *                              - Crop::BottomRight ('crop-bottom-right')
     *
     * @throws InvalidCropPositionException
     * @see Crop
     */
    public function cropToPosition(int $width, int $height, Crop|string $position): static
    {
        $crop = Crop::tryParse($position) ?? throw new InvalidCropPositionException();

        $this->buildParams['w'] = $width;
        $this->buildParams['h'] = $height;
        $this->buildParams['fit'] = $crop->value;

        return $this;
    }

    /**
     * Crop the image, specifying an exact focal point with optional zoom.
     *
     * You may also choose to zoom into your focal point by providing value for $zoom.
     * This should be between 1 and 100.  Each full step is the equivalent of a 100% zoom.
     * (eg. `2` is the equivalent of viewing the image at 200%). The suggested range is 1-10.
     */
    public function cropToFocalPoint(int $width, int $height, int $x, int $y, ?float $zoom = null): static
    {
        $this->buildParams['w'] = $width;
        $this->buildParams['h'] = $height;

        $crop = sprintf('crop-%s-%s', $x, $y);

        if ($zoom !== null) {
            $zoom = max(1, $zoom);
            $zoom = min(100, $zoom);
            $crop = sprintf('%s-%s', $crop, $zoom);
        }

        $this->buildParams['fit'] = $crop;

        return $this;
    }

    /**
     * Crop the image to specific dimensions before any other resize operations
     *
     * The top-left corner of the crop is specified as ($x, $y).
     *
     * @param int $x X ordinate of crop origin
     * @param int $y Y ordinate of crop origin
     */
    public function cropToBoundingBox(int $width, int $height, int $x, int $y): static
    {
        $this->buildParams['crop'] = sprintf('%s,%s,%s,%s', $width, $height, $x, $y);

        return $this;
    }
}
