<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidOrientationException;
use AmpedWeb\GlideUrl\Enums\Rotate;

/**
 * @link https://glide.thephpleague.com/4.0/api/orientation/
 */
trait HasOrientation
{
    /**
     * Rotate the image, or set its orientation from its Exif data with `auto`.
     *
     * With no argument the parameter is removed, and Glide uses its default of `auto`.
     *
     * @param Rotate|int|string|null $orientation A Rotate case, or its value as a string or integer:
     *                                           - Rotate::Auto ('auto')
     *                                           - Rotate::R0 ('0' or 0)
     *                                           - Rotate::R90 ('90' or 90)
     *                                           - Rotate::R180 ('180' or 180)
     *                                           - Rotate::R270 ('270' or 270)
     *
     * @throws InvalidOrientationException When a string or integer matches no Rotate case.
     */
    public function orientation(Rotate|int|string|null $orientation = null): static
    {
        if ($orientation === null) {
            unset($this->buildParams['or']);
            return $this;
        }

        // Rotate is backed by strings, so documented integers such as 90 are parsed in string form.
        $rotation = is_int($orientation) ? (string) $orientation : $orientation;

        $parsedRotation = is_string($rotation)
            ? Rotate::tryParse($rotation) ?? throw new InvalidOrientationException(sprintf(
                '"%s" is not a Glide orientation: expected one of "%s".',
                $rotation,
                implode('", "', array_column(Rotate::cases(), 'value')),
            ))
            : $rotation;

        $this->buildParams['or'] = $parsedRotation->value;

        return $this;
    }
}
