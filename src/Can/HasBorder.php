<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidBorderMethodException;
use AmpedWeb\GlideUrl\Exceptions\InvalidColourException;
use AmpedWeb\GlideUrl\Exceptions\InvalidDimensionException;
use AmpedWeb\GlideUrl\Interfaces\Border;

/**
 * This trait exposes the image border functionality.
 *
 * @link    https://glide.thephpleague.com/1.0/api/border/
 * @package AmpedWeb\GlideUrl\Can
 */
trait HasBorder
{
    use HasColourParser, HasDimensionParser;

    /**
     * Add a border to the image.
     *
     * @param int|string $width  Border width.  This can be either a relative dimension (See
     *                           {@link https://glide.thephpleague.com/1.0/api/relative-dimensions/}), in which case the
     *                           value should be a string, or an absolute value, in  which case the value should be an
     *                           integer.
     * @param string     $colour Sets the colour border.
     *                           See {@link https://glide.thephpleague.com/1.0/api/colors/} for more information on the
     *                           available colour formats.
     * @param string     $method Sets how the border should be displayed.  Available options:
     *                           - 'overlay': Place border on top of image (default)
     *                           - 'shrink': Shrink image within border (canvas does not change)
     *                           - 'expand': Expands canvas to accommodate border
     *
     *                           These are also available as interface constants:
     *                           - Border::$BORDERMETHOD_OVERLAY,
     *                           - Border::$BORDERMETHOD_SHRINK,
     *                           - Border::$BORDERMETHOD_EXPAND
     *
     * @throws InvalidBorderMethodException
     * @throws InvalidDimensionException
     * @throws InvalidColourException
     * @see HasDimensionParser::parseDimension()
     * @see Border
     */
    public function border(int|string $width, string $colour, string $method = 'overlay'): static
    {
        if ($method !== Border::OVERLAY &&
            $method !== Border::SHRINK &&
            $method !== Border::EXPAND
        ) {
            throw new InvalidBorderMethodException();
        }

        $this->buildParams['border'] = sprintf(
            '%s,%s,%s',
            $this->parseDimension($width),
            $this->parseColour($colour),
            $method
        );

        return $this;
    }
}
