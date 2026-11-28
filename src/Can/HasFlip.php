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
        if ($flip === null) {
            unset($this->buildParams['flip']);
            return $this;
        }

        $parsedFlip = is_string($flip)
            ? Flip::tryParse($flip) ?? throw new InvalidFlipException(sprintf(
                '"%s" is not a Glide flip: expected one of "%s".',
                $flip,
                implode('", "', array_column(Flip::cases(), 'value')),
            ))
            : $flip;

        $this->buildParams['flip'] = $parsedFlip->value;

        return $this;
    }
}
