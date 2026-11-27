<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidOrientationException;
use AmpedWeb\GlideUrl\Interfaces\Rotate;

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
     * @param int|string|null $orientation One of:
     *                            - 'auto'
     *                            - '0'
     *                            - '90'
     *                            - '180'
     *                            - '270'.
     *                            Or you can use one of the convenient static variables:
     *                            - Rotate::AUTO
     *                            - Rotate::R0
     *                            - Rotate::R90
     *                            - Rotate::R180
     *                            - Rotate::R270
     *
     * @throws InvalidOrientationException
     */
    public function orientation(int|string|null $orientation = null): static
    {
        // The Rotate constants are strings, so documented integers such as 90 are compared in string form.
        $rotation = is_int($orientation) ? (string) $orientation : $orientation;

        if ($rotation !== Rotate::AUTO &&
            $rotation !== Rotate::R0 &&
            $rotation !== Rotate::R90 &&
            $rotation !== Rotate::R180 &&
            $rotation !== Rotate::R270 &&
            $rotation !== null
        ) {
            throw new InvalidOrientationException();
        }

        $this->buildParams['or'] = $rotation;

        if ($rotation === null) {
            unset($this->buildParams['or']);
        }

        return $this;
    }
}
