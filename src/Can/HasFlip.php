<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidFlipException;
use AmpedWeb\GlideUrl\Enums\Flip;

/**
 * @link https://glide.thephpleague.com/4.0/api/flip/
 */
trait HasFlip
{
    /**
     * Flip the image horizontally, vertically or both.
     *
     * @param Flip|string|null $flip No argument removes the parameter. Otherwise a Flip case, or its value as a string:
     *                              - Flip::Both ('both'),
     *                              - Flip::Horizontal ('h'),
     *                              - Flip::Vertical ('v')
     *
     * @throws InvalidFlipException When a string matches no Flip case.
     */
    public function flip(Flip|string|null $flip = null): static
    {
        $parsedFlip = $flip === null
            ? null
            : Flip::tryParse($flip) ?? throw new InvalidFlipException(Flip::invalidValueMessage($flip, 'flip'));

        $this->setOrClearParam('flip', $parsedFlip?->value);

        return $this;
    }
}
