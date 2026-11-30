<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidColorException;
use AmpedWeb\GlideUrl\Values\Color;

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
     * @param string|null $color No argument removes the parameter.
     *
     * @throws InvalidColorException
     */
    public function bg(?string $color = null): static
    {
        $this->setOrClearParam('bg', $color === null ? null : Color::parse($color)->value);

        return $this;
    }

    /**
     * Sets the background colour of the image.  Alias of bg().
     *
     * @throws InvalidColorException
     * @see HasBackground::bg()
     */
    public function background(?string $color = null): static
    {
        return $this->bg($color);
    }
}
