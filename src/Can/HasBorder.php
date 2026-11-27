<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidBorderMethodException;
use AmpedWeb\GlideUrl\Exceptions\InvalidColourException;
use AmpedWeb\GlideUrl\Exceptions\InvalidDimensionException;
use AmpedWeb\GlideUrl\Enums\Border;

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
     * @param Border|string $method Sets how the border should be displayed. A Border case, or its value as a
     *                              string:
     *                              - Border::Overlay ('overlay'): Place border on top of image (default)
     *                              - Border::Shrink ('shrink'): Shrink image within border (canvas does not change)
     *                              - Border::Expand ('expand'): Expands canvas to accommodate border
     *
     * @throws InvalidBorderMethodException
     * @throws InvalidDimensionException
     * @throws InvalidColourException
     * @see HasDimensionParser::parseDimension()
     * @see Border
     */
    public function border(int|string $width, string $colour, Border|string $method = Border::Overlay): static
    {
        $borderMethod = Border::tryParse($method) ?? throw new InvalidBorderMethodException();

        $this->buildParams['border'] = sprintf(
            '%s,%s,%s',
            $this->parseDimension($width),
            $this->parseColour($colour),
            $borderMethod->value
        );

        return $this;
    }
}
