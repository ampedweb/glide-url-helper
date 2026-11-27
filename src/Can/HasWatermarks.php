<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidDimensionException;
use AmpedWeb\GlideUrl\Exceptions\InvalidMarkFitException;
use AmpedWeb\GlideUrl\Exceptions\InvalidMarkPositionException;
use AmpedWeb\GlideUrl\Enums\Fit;
use AmpedWeb\GlideUrl\Interfaces\Position;

/**
 * This trait provides watermarks functionality
 *
 * @package AmpedWeb\GlideUrl\Can
 * @link    https://glide.thephpleague.com/1.0/api/watermarks/
 */
trait HasWatermarks
{
    use HasDimensionParser;

    public static string $MARKPOS_TOP_LEFT = 'top-left';

    public static string $MARKPOS_TOP = 'top';

    public static string $MARKPOS_TOP_RIGHT = 'top-right';

    public static string $MARKPOS_LEFT = 'left';

    public static string $MARKPOS_CENTER = 'center';

    public static string $MARKPOS_RIGHT = 'right';

    public static string $MARKPOS_BOTTOM_LEFT = 'bottom-left';

    public static string $MARKPOS_BOTTOM = 'bottom';

    public static string $MARKPOS_BOTTOM_RIGHT = 'bottom-right';

    /**
     * Adds a watermark to the image.
     *
     * Must be a path to an image in the watermarks file system, as configured in your server.
     *
     * If $filename is null, the watermark parameter is removed
     */
    public function mark(?string $filename = null): static
    {
        $this->buildParams['mark'] = $filename;

        if ($filename === null) {
            unset($this->buildParams['mark']);
        }

        return $this;
    }

    /**
     * Sets the width of the watermark in pixels, or using relative dimensions.
     *
     * If $dimension is null, the watermark width parameter is removed
     *
     * @throws InvalidDimensionException
     */
    public function markWidth(int|string|null $dimension = null): static
    {
        if ($dimension === null) {
            unset($this->buildParams['markw']);
            return $this;
        }

        $this->buildParams['markw'] = $this->parseDimension($dimension);

        return $this;
    }

    /**
     * Sets the height of the watermark in pixels, or using relative dimensions.
     *
     * If $dimension is null, the height parameter is removed
     *
     * @throws InvalidDimensionException
     */
    public function markHeight(int|string|null $dimension = null): static
    {
        if ($dimension === null) {
            unset($this->buildParams['markh']);
            return $this;
        }

        $this->buildParams['markh'] = $this->parseDimension($dimension);

        return $this;
    }

    /**
     * Sets how the watermark is fitted to its target dimensions.
     *
     * Accepts:
     *
     * - `contain`: Default. Resizes the image to fit within the width and height boundaries without cropping,
     * distorting or altering the aspect ratio.
     * - `max`: Resizes the image to fit within the width and height boundaries without cropping, distorting or
     * altering the aspect ratio, and will also not increase the size of the image if it is smaller than the output
     * size.
     * - `fill`: Resizes the image to fit within the width and height boundaries without cropping or distorting the
     * image, and the remaining space is filled with the background color. The resulting image will match the
     * constraining dimensions.
     * - `stretch`: Stretches the image to fit the constraining dimensions exactly. The resulting image will fill the
     * dimensions, and will not maintain the aspect ratio of the input image.
     * - `crop`: Resizes the image to fill the width and height boundaries and crops any excess image data. The
     * resulting image will match the width and height constraints without distorting the image. See the crop page for
     * more information.
     *
     * @param Fit|string $fit A Fit case, or its value as a string:
     *                        - Fit::Contain (`contain`): Default. Resizes the image to fit within the width and height
     *                        boundaries without cropping, distorting or altering the aspect ratio.
     *                        - Fit::Max (`max`): Resizes the image to fit within the width and height boundaries without
     *                        cropping, distorting or altering the aspect ratio, and will also not increase the size of
     *                        the image if it is smaller than the output size.
     *                        - Fit::Fill (`fill`): Resizes the image to fit within the width and height boundaries
     *                        without cropping or distorting the image, and the remaining space is filled with the
     *                        background color. The resulting image will match the constraining dimensions.
     *                        - Fit::FillMax (`fill-max`): As `fill`, but up-scales the image if it is smaller.
     *                        - Fit::Stretch (`stretch`): Stretches the image to fit the constraining dimensions exactly.
     *                        The resulting image will fill the dimensions, and will not maintain the aspect ratio of
     *                        the input image.
     *                        - Fit::Crop (`crop`): Resizes the image to fill the width and height boundaries and crops
     *                        any excess image data. The resulting image will match the width and height constraints
     *                        without distorting the image. See the crop page for more information.
     *
     * @throws InvalidMarkFitException
     */
    public function markFit(Fit|string $fit = Fit::Contain): static
    {
        $markFit = Fit::tryParse($fit) ?? throw new InvalidMarkFitException();

        $this->buildParams['markfit'] = $markFit->value;

        return $this;
    }

    /**
     * Sets how far the watermark is away from the left and right edges of the image.
     *
     * Set in pixels, or using relative dimensions. Ignored if `markpos` is set to center.
     *
     * If $dimension is null, the parameter is removed
     *
     * @throws InvalidDimensionException
     */
    public function markX(int|string|null $dimension = null): static
    {
        if ($dimension === null) {
            unset ($this->buildParams['markx']);
            return $this;
        }

        $this->buildParams['markx'] = $this->parseDimension($dimension);

        return $this;
    }

    /**
     * Sets how far the watermark is away from the top and bottom edges of the image.
     *
     * Set in pixels, or using relative dimensions. Ignored if `markpos` is set to center.
     *
     * If $dimension is null, the parameter is removed.
     *
     * @throws InvalidDimensionException
     */
    public function markY(int|string|null $dimension = null): static
    {
        if ($dimension === null) {
            unset($this->buildParams['marky']);
            return $this;
        }

        $this->buildParams['marky'] = $this->parseDimension($dimension);

        return $this;
    }

    /**
     * Sets how far the watermark is away from edges of the image.
     *
     * Basically a shortcut for using both `markx` and `marky`. Set in pixels, or using relative dimensions. Ignored if
     * `markpos` is set to center.
     *
     * If $dimension is null, the parameter is removed.
     *
     * @throws InvalidDimensionException
     */
    public function markPad(int|string|null $dimension = null): static
    {
        if ($dimension === null) {
            unset ($this->buildParams['markpad']);
            return $this;
        }

        $this->buildParams['markpad'] = $this->parseDimension($dimension);

        return $this;
    }

    /**
     * Sets where the watermark is positioned.
     *
     * Accepts `top-left`, `top`, `top-right`, `left`, `center`, `right`, `bottom-left`, `bottom`, `bottom-right`.
     * Default is `center`.
     *
     * @param string $position Accepts :
     *                         - `top-left`
     *                         - `top`,
     *                         - `top-right`,
     *                         - `left`,
     *                         - `center`,
     *                         - `right`,
     *                         - `bottom-left`,
     *                         - `bottom`,
     *                         - `bottom-right`.
     *
     * @throws InvalidMarkPositionException
     */
    public function markPos(string $position = 'center'): static
    {
        if ($position !== Position::TOP_LEFT &&
            $position !== Position::TOP &&
            $position !== Position::TOP_RIGHT &&
            $position !== Position::LEFT &&
            $position !== Position::CENTER &&
            $position !== Position::RIGHT &&
            $position !== Position::BOTTOM_LEFT &&
            $position !== Position::BOTTOM &&
            $position !== Position::BOTTOM_RIGHT
        ) {
            throw new InvalidMarkPositionException();
        }

        $this->buildParams['markpos'] = $position;

        return $this;
    }

    /**
     * Sets the opacity of the watermark.
     *
     * Use values between `0` and `100`, where `100` is fully opaque, and `0` is fully transparent. The default value
     * is `100`.
     */
    public function markAlpha(int $alpha = 100): static
    {
        $alpha = max(0, $alpha);
        $alpha = min($alpha, 100);

        $this->buildParams['markalpha'] = $alpha;

        return $this;
    }
}
