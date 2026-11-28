<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidBorderMethodException;
use AmpedWeb\GlideUrl\Exceptions\InvalidColourException;
use AmpedWeb\GlideUrl\Exceptions\InvalidDimensionException;
use AmpedWeb\GlideUrl\Enums\Border;
use AmpedWeb\GlideUrl\Values\Colour;
use AmpedWeb\GlideUrl\Values\Dimension;

/**
 * @link https://glide.thephpleague.com/4.0/api/border/
 */
trait HasBorder
{
    /**
     * Add a border to the image.
     *
     * A shrink border makes Glide fail when twice its width reaches the image's width or height, that is, when it
     * is half the shorter side or wider. The library cannot check this, because it never sees the image.
     *
     * @param int|string|null $width  An absolute width in pixels, or a relative one such as "5w" (See
     *                                {@link https://glide.thephpleague.com/4.0/api/relative-dimensions/}). No width
     *                                and no colour removes the parameter.
     * @param string|null     $colour The colour of the border, required with a width and rejected without one.
     *                                See {@link https://glide.thephpleague.com/4.0/api/colors/} for the formats.
     * @param Border|string   $method How the border is drawn. A Border case, or its value as a string:
     *                                - Border::Overlay ('overlay'): Place border on top of image (default)
     *                                - Border::Shrink ('shrink'): Shrink image within border (canvas does not
     *                                  change)
     *                                - Border::Expand ('expand'): Expands canvas to accommodate border
     *
     * @throws InvalidBorderMethodException
     * @throws InvalidDimensionException When the width is missing beside a colour, or is not a Glide dimension.
     * @throws InvalidColourException When the colour is missing beside a width, or is in no Glide format.
     * @see Dimension
     * @see Border
     */
    public function border(
        int|string|null $width = null,
        ?string $colour = null,
        Border|string $method = Border::Overlay,
    ): static {
        if ($width === null && $colour !== null) {
            throw new InvalidDimensionException(sprintf('A border of colour "%s" needs a width.', $colour));
        }

        if ($width === null) {
            $this->setOrClearParam('border', null);

            return $this;
        }

        $borderMethod = Border::tryParse($method) ?? throw new InvalidBorderMethodException(sprintf(
            '"%s" is not a Glide border method: expected "overlay", "shrink" or "expand".',
            // Only a string can fail to parse, as every Border case parses to itself.
            $method instanceof Border ? $method->value : $method,
        ));

        $borderColour = $colour ?? throw new InvalidColourException(sprintf(
            'A border of width "%s" needs a colour.',
            $width,
        ));

        $this->setOrClearParam('border', sprintf(
            '%s,%s,%s',
            Dimension::parse($width)->value,
            Colour::parse($borderColour)->value,
            $borderMethod->value,
        ));

        return $this;
    }
}
