<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Enums;

use AmpedWeb\GlideUrl\Concerns\ParsesValue;

enum Fit: string
{
    use ParsesValue;

    /**
     * Glide's `fit` takes a crop position as well as a fit, so a setter for it accepts either. The case is returned
     * rather than its value, so that a caller with a narrower allowlist can tell a fit from a crop position without
     * parsing the value again.
     *
     * @return self|Crop|null Null when a string is neither a fit nor a crop position.
     */
    public static function tryResolve(self|Crop|string $value): self|Crop|null
    {
        if (!is_string($value)) {
            return $value;
        }

        return self::tryFrom($value) ?? Crop::tryFrom($value);
    }

    /**
     * Default.  Resize the image to fit within the width and height boundaries without cropping,
     * distorting or altering the aspect ratio.
     *
     * @see \AmpedWeb\GlideUrl\Can\HasSize::fit()
     */
    case Contain = 'contain';

    /**
     * Resizes the image to fill the width and height boundaries and crops any excess image data. The
     * resulting image will match the width and height constraints without distorting the image. Glide reads it
     * as `cover`.
     *
     * @see \AmpedWeb\GlideUrl\Can\HasSize::fit()
     * @see \AmpedWeb\GlideUrl\Can\HasCrop
     */
    case Crop = 'crop';

    /**
     * Resizes the image to fill the width and height boundaries and crops any excess image data. The
     * resulting image will match the width and height constraints without distorting the image. `crop` is an
     * alias of it.
     *
     * @see \AmpedWeb\GlideUrl\Can\HasSize::fit()
     * @see \AmpedWeb\GlideUrl\Can\HasCrop
     */
    case Cover = 'cover';

    /**
     * Resizes the image to fit within the width and height boundaries without cropping or distorting the
     * image, and the remaining space is filled with the background color. The resulting image will match the
     * constraining dimensions.
     *
     * @see \AmpedWeb\GlideUrl\Can\HasSize::fit()
     */
    case Fill = 'fill';

    /**
     * Resizes the image to fit within the width and height boundaries without cropping but up-scaling the image if it’s smaller.
     * The finished image will have remaining space on either width or height (except if the aspect ratio of the new image is the same as the old image).
     * The remaining space will be filled with the background color. The resulting image will match the constraining dimensions.
     *
     * @see \AmpedWeb\GlideUrl\Can\HasSize::fit()
     */
    case FillMax = 'fill-max';

    /**
     * Resizes the image to fit within the width and height boundaries without cropping, distorting or
     * altering the aspect ratio, and will also not increase the size of the image if it is smaller than the
     * output size.
     *
     * @see \AmpedWeb\GlideUrl\Can\HasSize::fit()
     */
    case Max = 'max';

    /**
     * Stretches the image to fit the constraining dimensions exactly. The resulting image will fill the
     * dimensions, and will not maintain the aspect ratio of the input image.
     *
     * @see \AmpedWeb\GlideUrl\Can\HasSize::fit()
     */
    case Stretch = 'stretch';
}
