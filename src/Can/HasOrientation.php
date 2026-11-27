<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidOrientationException;
use AmpedWeb\GlideUrl\Enums\Rotate;

/**
 * Trait Orientation
 *
 * @see     https://glide.thephpleague.com/1.0/api/orientation/
 * @package AmpedWeb\GlideUrl\Can
 */
trait HasOrientation
{
    public static string $ORIENTATION_AUTO = 'auto';
    public static string $ORIENTATION_0 = '0';
    public static string $ORIENTATION_90 = '90';
    public static string $ORIENTATION_180 = '180';
    public static string $ORIENTATION_270 = '270';

    /**
     * Rotate the image/set image orientation.  Default value is `auto`.
     *
     * The `auto` option uses Exif data to decide on orientation.
     *
     * If $orientation is not passed, or `null` is passed, the orientation Glide parameter is removed
     *
     * @param Rotate|int|string|null $orientation A Rotate case, or its value as a string or integer:
     *                                           - Rotate::Auto ('auto')
     *                                           - Rotate::R0 ('0' or 0)
     *                                           - Rotate::R90 ('90' or 90)
     *                                           - Rotate::R180 ('180' or 180)
     *                                           - Rotate::R270 ('270' or 270)
     *
     * @throws InvalidOrientationException
     */
    public function orientation(Rotate|int|string|null $orientation = null): static
    {
        if ($orientation === null) {
            unset($this->buildParams['or']);
            return $this;
        }

        // Rotate is backed by strings, so documented integers such as 90 are parsed in string form.
        $rotation = is_int($orientation) ? (string) $orientation : $orientation;

        $parsedRotation = Rotate::tryParse($rotation) ?? throw new InvalidOrientationException();

        $this->buildParams['or'] = $parsedRotation->value;

        return $this;
    }
}
