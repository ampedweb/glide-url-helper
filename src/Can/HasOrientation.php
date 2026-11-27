<?php


namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidOrientationException;
use AmpedWeb\GlideUrl\Interfaces\Rotate;

/**
 * Trait Orientation
 *
 * @property array $buildParams
 *
 * @see     https://glide.thephpleague.com/1.0/api/orientation/
 * @package AmpedWeb\GlideUrl\Can
 */
trait HasOrientation
{
    public static $ORIENTATION_AUTO = 'auto';
    public static $ORIENTATION_0 = '0';
    public static $ORIENTATION_90 = '90';
    public static $ORIENTATION_180 = '180';
    public static $ORIENTATION_270 = '270';

    /**
     * Rotate the image/set image orientation.  Default value is `auto`.
     *
     * The `auto` option uses Exif data to decide on orientation.
     *
     * If $orientation is not passed, or `null` is passed, the orientation Glide parameter is removed
     *
     * @param string|null $orientation One of:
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
     * @return $this
     * @throws InvalidOrientationException
     */
    public function orientation(?string $orientation = null)
    {
        if ($orientation !== Rotate::AUTO &&
            $orientation !== Rotate::R0 &&
            $orientation !== Rotate::R90 &&
            $orientation !== Rotate::R180 &&
            $orientation !== Rotate::R270 &&
            $orientation !== null
        ) {
            throw new InvalidOrientationException();
        }

        $this->buildParams['or'] = $orientation;

        if ($orientation === null) {
            unset($this->buildParams['or']);
        }

        return $this;
    }
}