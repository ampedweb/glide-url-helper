<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidColourException;
use AmpedWeb\GlideUrl\Values\Colour;

/**
 * @link https://glide.thephpleague.com/4.0/api/background/
 */
trait HasBackground
{
    /**
     * Sets the background colour of the image.
     *
     * See {@link https://glide.thephpleague.com/4.0/api/colors/} for the colour formats Glide reads.
     *
     * @param string|null $colour No argument removes the parameter.
     *
     * @throws InvalidColourException
     */
    public function bg(?string $colour = null): static
    {
        $this->setOrClearParam('bg', $colour === null ? null : Colour::parse($colour)->value);

        return $this;
    }

    /**
     * Sets the background colour of the image.  Alias of bg().
     *
     * @throws InvalidColourException
     * @see HasBackground::bg()
     */
    public function background(?string $colour = null): static
    {
        return $this->bg($colour);
    }
}
