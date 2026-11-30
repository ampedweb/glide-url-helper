<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidCropException;
use AmpedWeb\GlideUrl\Exceptions\InvalidCropPositionException;
use AmpedWeb\GlideUrl\Exceptions\InvalidSizeException;
use AmpedWeb\GlideUrl\Enums\Crop;
use AmpedWeb\GlideUrl\Enums\Fit;

/**
 * `crop()`, `cropToPosition()` and `cropToFocalPoint()` write `w`, `h` and `fit`, which `size()` and `fit()` clear
 * when called with no argument. `cropToBoundingBox()` writes `crop` and clears it itself.
 *
 * @link https://glide.thephpleague.com/4.0/api/crop/
 */
trait HasCrop
{
    /**
     * Resizes the image to fill the width and height boundaries.  Crops any excess image data.
     *
     * The resulting image will match the width and height constraints without distorting the image.
     *
     * This is the equivalent of `fit=crop`
     *
     * @throws InvalidSizeException When $width or $height is zero or negative.
     */
    public function crop(int $width, int $height): static
    {
        return $this->size($width, $height)->fit(Fit::Crop);
    }

    /**
     * Crop and specify the crop position.
     *
     * @param Crop|string $position A Crop case, or its value as a string:
     *                              - Crop::TopLeft ('crop-top-left'),
     *                              - Crop::Top ('crop-top'),
     *                              - Crop::TopRight ('crop-top-right'),
     *                              - Crop::Left ('crop-left'),
     *                              - Crop::Center ('crop-center'), the same as `crop()`,
     *                              - Crop::Right ('crop-right'),
     *                              - Crop::BottomLeft ('crop-bottom-left'),
     *                              - Crop::Bottom ('crop-bottom'),
     *                              - Crop::BottomRight ('crop-bottom-right')
     *
     * @throws InvalidCropPositionException When a string is not a crop position.
     * @throws InvalidSizeException When $width or $height is zero or negative.
     * @see Crop
     */
    public function cropToPosition(int $width, int $height, Crop|string $position): static
    {
        $crop = Crop::tryParse($position)
            ?? throw new InvalidCropPositionException(Crop::invalidValueMessage($position, 'crop position'));

        return $this->size($width, $height)->fit($crop);
    }

    /**
     * Crop the image, specifying an exact focal point with optional zoom.
     *
     * $x and $y are percentages of the width and height, clamped to 0 to 100.
     *
     * You may also choose to zoom into your focal point by providing value for $zoom, which is clamped to 1 to 100.
     * Each full step is the equivalent of a 100% zoom (`2` is the equivalent of viewing the image at 200%). The
     * suggested range is 1 to 10.
     *
     * @throws InvalidCropException When $zoom is NAN.
     * @throws InvalidSizeException When $width or $height is zero or negative.
     */
    public function cropToFocalPoint(int $width, int $height, int $x, int $y, ?float $zoom = null): static
    {
        $fit = $this->focalPointFit($x, $y, $zoom);

        $this->size($width, $height);
        $this->setOrClearParam('fit', $fit);

        return $this;
    }

    /**
     * Crop the image to specific dimensions before any other resize operations
     *
     * The top-left corner of the crop is specified as ($x, $y). No arguments remove the parameter.
     *
     * Glide applies no crop at all when $x or $y is negative, so the library rejects one. It also applies none when
     * the corner lies outside the image, which the library cannot check, because it never sees the image.
     *
     * @param ?int $x X ordinate of crop origin, zero or more
     * @param ?int $y Y ordinate of crop origin, zero or more
     *
     * @throws InvalidCropException When some of the four arguments are given but not all, or $x or $y is negative.
     * @throws InvalidSizeException When $width or $height is zero or negative.
     */
    public function cropToBoundingBox(?int $width = null, ?int $height = null, ?int $x = null, ?int $y = null): static
    {
        $box = [$width, $height, $x, $y];

        if ($box === [null, null, null, null]) {
            $this->setOrClearParam('crop', null);

            return $this;
        }

        if ($width === null || $height === null || $x === null || $y === null) {
            throw new InvalidCropException(sprintf(
                '"%s" is not a Glide bounding box: expected a width, a height, an x and a y, or none of them to '
                . 'clear it.',
                implode(',', array_map(
                    static fn (?int $value): string => $value === null ? 'null' : (string) $value,
                    $box,
                )),
            ));
        }

        // The size is checked first, so a box wrong in both ways is reported as it was before offsets were checked.
        $checkedWidth = $this->positiveSize($width);
        $checkedHeight = $this->positiveSize($height);

        if ($x < 0 || $y < 0) {
            throw new InvalidCropException(sprintf(
                '"%d,%d,%d,%d" is not a Glide bounding box: expected an x and a y of zero or more.',
                $width,
                $height,
                $x,
                $y,
            ));
        }

        $this->setOrClearParam('crop', sprintf('%d,%d,%d,%d', $checkedWidth, $checkedHeight, $x, $y));

        return $this;
    }

    /**
     * Glide falls back to a centered crop when either offset or the zoom is above 100, so each is clamped to the
     * range Glide reads rather than left to be ignored.
     *
     * @throws InvalidCropException
     */
    private function focalPointFit(int $x, int $y, ?float $zoom): string
    {
        $fit = sprintf('crop-%d-%d', $this->clamp($x, 0, 100), $this->clamp($y, 0, 100));

        if ($zoom === null) {
            return $fit;
        }

        if (is_nan($zoom)) {
            throw new InvalidCropException('NAN is not a Glide zoom: expected a number from 1 to 100.');
        }

        return sprintf('%s-%s', $fit, $this->clamp($zoom, 1, 100));
    }
}
