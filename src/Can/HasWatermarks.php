<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Enums\Crop;
use AmpedWeb\GlideUrl\Enums\Fit;
use AmpedWeb\GlideUrl\Enums\Position;
use AmpedWeb\GlideUrl\Exceptions\InvalidDimensionException;
use AmpedWeb\GlideUrl\Exceptions\InvalidMarkFitException;
use AmpedWeb\GlideUrl\Exceptions\InvalidMarkPositionException;
use AmpedWeb\GlideUrl\Values\Dimension;

/**
 * @link https://glide.thephpleague.com/4.0/api/watermarks/
 */
trait HasWatermarks
{
    /**
     * Adds a watermark to the image.
     *
     * Must be a path to an image in the watermarks file system, as configured in your server.
     *
     * If $filename is null or an empty string, the watermark parameter is removed. Glide adds no watermark for an
     * empty `mark`, so sending one only lengthens the URL.
     */
    public function mark(?string $filename = null): static
    {
        $this->setOrClearParam('mark', $filename === '' ? null : $filename);

        return $this;
    }

    /**
     * Sets the width of the watermark in pixels, or using relative dimensions.
     *
     * If $dimension is null, the watermark width parameter is removed
     *
     * @throws InvalidDimensionException
     * @see Dimension
     */
    public function markWidth(int|string|null $dimension = null): static
    {
        $this->setOrClearDimension('markw', $dimension);

        return $this;
    }

    /**
     * Sets the height of the watermark in pixels, or using relative dimensions.
     *
     * If $dimension is null, the height parameter is removed
     *
     * @throws InvalidDimensionException
     * @see Dimension
     */
    public function markHeight(int|string|null $dimension = null): static
    {
        $this->setOrClearDimension('markh', $dimension);

        return $this;
    }

    /**
     * Sets how the watermark is fitted to its target dimensions.
     *
     * Glide's watermark manipulator accepts fewer fits than its `fit` parameter: it drops `fill`, `fill-max` and
     * `cover` without an error, so they are rejected here.
     *
     * @param Fit|Crop|string|null $fit A Fit case, a Crop position, or the value of either as a string:
     *                                  - Fit::Contain (`contain`): Resizes the image to fit within the width and
     *                                  height boundaries without cropping, distorting or altering the aspect ratio.
     *                                  - Fit::Max (`max`): As `contain`, and will also not increase the size of the
     *                                  image if it is smaller than the output size.
     *                                  - Fit::Stretch (`stretch`): Stretches the image to fit the constraining
     *                                  dimensions exactly, without maintaining the aspect ratio.
     *                                  - Fit::Crop (`crop`): Resizes the image to fill the width and height
     *                                  boundaries and crops any excess image data.
     *                                  - any Crop case, such as Crop::TopLeft (`crop-top-left`): As `crop`, keeping
     *                                  the named part of the image.
     *                                  No argument removes the parameter, so Glide uses its default of `contain`.
     *
     * @throws InvalidMarkFitException When the fit is one Glide ignores for a watermark, or no fit at all.
     */
    public function markFit(Fit|Crop|string|null $fit = null): static
    {
        $this->setOrClearParam('markfit', $fit === null ? null : $this->resolveMarkFit($fit)->value);

        return $this;
    }

    /**
     * Sets how far the watermark is away from the left and right edges of the image.
     *
     * Set in pixels, or using relative dimensions. With `markpos` set to `center`, it moves the watermark right of
     * the centre.
     *
     * If $dimension is null, the parameter is removed
     *
     * @throws InvalidDimensionException
     * @see Dimension
     */
    public function markX(int|string|null $dimension = null): static
    {
        $this->setOrClearDimension('markx', $dimension);

        return $this;
    }

    /**
     * Sets how far the watermark is away from the top and bottom edges of the image.
     *
     * Set in pixels, or using relative dimensions. With `markpos` set to `center`, it moves the watermark below
     * the centre.
     *
     * If $dimension is null, the parameter is removed.
     *
     * @throws InvalidDimensionException
     * @see Dimension
     */
    public function markY(int|string|null $dimension = null): static
    {
        $this->setOrClearDimension('marky', $dimension);

        return $this;
    }

    /**
     * Sets how far the watermark is away from edges of the image.
     *
     * A shortcut for using both `markx` and `marky`, which it overrides. Set in pixels, or using relative
     * dimensions.
     *
     * If $dimension is null, the parameter is removed.
     *
     * @throws InvalidDimensionException
     * @see Dimension
     */
    public function markPad(int|string|null $dimension = null): static
    {
        $this->setOrClearDimension('markpad', $dimension);

        return $this;
    }

    /**
     * Sets where the watermark is positioned.
     *
     * @param Position|string|null $position A Position case, or its value as a string:
     *                                       - Position::TopLeft (`top-left`),
     *                                       - Position::Top (`top`),
     *                                       - Position::TopRight (`top-right`),
     *                                       - Position::Left (`left`),
     *                                       - Position::Centre (`center`),
     *                                       - Position::Right (`right`),
     *                                       - Position::BottomLeft (`bottom-left`),
     *                                       - Position::Bottom (`bottom`),
     *                                       - Position::BottomRight (`bottom-right`).
     *                                       No argument removes the parameter, so Glide uses its default of
     *                                       `bottom-right`.
     *
     * @throws InvalidMarkPositionException
     */
    public function markPos(Position|string|null $position = null): static
    {
        $this->setOrClearParam('markpos', $position === null ? null : $this->resolveMarkPos($position)->value);

        return $this;
    }

    /**
     * Sets the opacity of the watermark.
     *
     * @param int|null $alpha Clamped to 0 to 100, where `100` is fully opaque and `0` is fully transparent. No
     *                        argument removes the parameter, so Glide uses its default of 100.
     */
    public function markAlpha(?int $alpha = null): static
    {
        $this->setOrClearParam('markalpha', $alpha === null ? null : $this->clamp($alpha, 0, 100));

        return $this;
    }

    /**
     * @throws InvalidDimensionException
     */
    private function setOrClearDimension(string $key, int|string|null $dimension): void
    {
        $this->setOrClearParam($key, $dimension === null ? null : Dimension::parse($dimension)->value);
    }

    /**
     * Glide's `markfit` allowlist, in its watermark manipulator, is narrower than the fits `Fit::tryResolve()` knows.
     *
     * @throws InvalidMarkFitException
     */
    private function resolveMarkFit(Fit|Crop|string $fit): Fit|Crop
    {
        $resolved = Fit::tryResolve($fit);

        if ($resolved instanceof Crop) {
            return $resolved;
        }

        return match ($resolved) {
            Fit::Contain, Fit::Max, Fit::Stretch, Fit::Crop => $resolved,
            default => throw new InvalidMarkFitException(sprintf(
                '"%s" is not a Glide watermark fit: expected "contain", "max", "stretch", "crop" or a crop position.',
                is_string($fit) ? $fit : $fit->value,
            )),
        };
    }

    /**
     * @throws InvalidMarkPositionException
     */
    private function resolveMarkPos(Position|string $position): Position
    {
        return Position::tryParse($position) ?? throw new InvalidMarkPositionException(sprintf(
            '"%s" is not a Glide watermark position: expected a Position case or its value, such as "top-left".',
            // Only a string can fail to parse, as every Position case parses to itself.
            $position instanceof Position ? $position->value : $position,
        ));
    }
}
