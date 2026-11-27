<?php


namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidFilterException;
use AmpedWeb\GlideUrl\Interfaces\Filter;

/**
 * This trait exposes image effects functionality
 *
 * @link    https://glide.thephpleague.com/1.0/api/effects/
 * @package AmpedWeb\GlideUrl\Can
 */
trait HasEffects
{
    /**
     * @property array $buildParams
     */

    /**
     * Adds a blur effect to the image. Use values between 0 and 100.
     *
     * @param int $blur Blur - use values between 0 and 100
     *
     * @return HasEffects
     */
    public function blur(int $blur = 0)
    {
        $blur = max(0, $blur);
        $blur = min($blur, 100);

        $this->buildParams['blur'] = $blur;

        return $this;
    }

    /**
     * Applies a pixelation effect to the image.  Use values between 0 and 1000.
     *
     * @param int $pixelation Pixelation - use values between 0 and 1000
     *
     * @return HasEffects
     */
    public function pixel(int $pixelation = 0)
    {
        $pixelation = max(0, $pixelation);
        $pixelation = min(1000, $pixelation);

        $this->buildParams['pixel'] = $pixelation;

        return $this;
    }

    /**
     * Applies a pixelation effect to the image.  Use values between 0 and 1000.
     *
     * @param int $pixelation Pixelation - use values between 0 and 1000
     *
     * @return HasEffects|\AmpedWeb\GlideUrl\FluentUrlBuilder
     * @see HasEffects::pixel()
     */
    public function pixelate(int $pixelation = 0)
    {
        return $this->pixel($pixelation);
    }

    /**
     * Applies a filter effect to the image.  Accepts greyscale or sepia.
     *
     * Filter is removed if `null` is passed.
     *
     * @param string|null $filter Filter to apply.  Acceptable values are:
     *                       - 'greyscale',
     *                       - 'sepia'.
     *
     *                       Or, you can use one of the static strings:
     *                       - Filter::GREYSCALE,
     *                       - Filter::SEPIA
     *
     * @return HasEffects
     * @throws InvalidFilterException
     */
    public function filt(?string $filter = null)
    {
        if ($filter !== Filter::GREYSCALE &&
            $filter !== Filter::SEPIA &&
            $filter !== null
        ) {
            throw new InvalidFilterException();
        }

        $this->buildParams['filt'] = $filter;

        if ($filter === null) {
            unset($this->buildParams['filt']);
        }

        return $this;
    }

    /**
     * Applies a filter effect to the image.  Accepts greyscale or sepia.
     *
     * Filter is removed if `null` is passed.
     *
     * @param string|null $filter Filter to apply.  Acceptable values are:
     *                       - 'greyscale',
     *                       - 'sepia'.
     *
     *                       Or, you can use one of the static strings:
     *                       - Filter::GREYSCALE,
     *                       - Filter::SEPIA
     *
     * @return HasEffects|\AmpedWeb\GlideUrl\FluentUrlBuilder
     * @throws InvalidFilterException
     * @see HasEffects::filt()
     */
    public function filter(?string $filter = null)
    {
        return $this->filt($filter);
    }
}