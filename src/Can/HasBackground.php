<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidColourException;

/**
 * This trait provides background-related functionality
 *
 * @package AmpedWeb\GlideUrl\Can
 *
 * @link    https://glide.thephpleague.com/1.0/api/background/
 */
trait HasBackground
{
    use HasColourParser;

    /**
     * Sets the background color of the image.
     *
     * See colors {@link https://glide.thephpleague.com/1.0/api/background/} for more information on the available
     * color formats.
     *
     * @throws InvalidColourException
     */
    public function bg(string $colour): static
    {
        $this->buildParams['bg'] = $this->parseColour($colour);

        return $this;
    }

    /**
     * Sets the background colour of the image.  Alias of bg().
     *
     * @throws InvalidColourException
     * @see HasBackground::bg()
     */
    public function background(string $colour): static
    {
        return $this->bg($colour);
    }
}
