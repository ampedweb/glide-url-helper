<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidFlipException;
use AmpedWeb\GlideUrl\Enums\Flip;

/**
 * Trait Flip
 *
 * @see https://glide.thephpleague.com/1.0/api/flip/
 * @package AmpedWeb\GlideUrl\Can
 */
trait HasFlip
{
    /**
     * Flip the image
     *
     * If $flip is `null`, the flip parameter is removed
     *
     * @param Flip|string|null $flip A Flip case, or its value as a string, or null to remove the parameter:
     *                              - Flip::Both ('both'),
     *                              - Flip::Horizontal ('h'),
     *                              - Flip::Vertical ('v')
     *
     * @throws InvalidFlipException
     */
    public function flip(Flip|string|null $flip = null): static
    {
        if ($flip === null) {
            unset($this->buildParams['flip']);
            return $this;
        }

        $parsedFlip = Flip::tryParse($flip) ?? throw new InvalidFlipException();

        $this->buildParams['flip'] = $parsedFlip->value;

        return $this;
    }
}
