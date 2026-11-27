<?php


namespace AmpedWeb\GlideUrl\Can;


use AmpedWeb\GlideUrl\Exceptions\InvalidDimensionException;

/**
 * This trait parses relative dimensions.
 *
 * @link https://glide.thephpleague.com/1.0/api/relative-dimensions/
 * @package AmpedWeb\GlideUrl\Can
 */
trait HasDimensionParser
{
    /**
     * @property array $buildParams
     */

    /**
     * Identify a relative dimension
     */
    protected function dimensionIsRelative(string $dimension): bool
    {
        $dimensionRegex = '/^[0-9]+[wh]$/';

        return (preg_match($dimensionRegex, $dimension) > 0);
    }

    /**
     * Identify a numeric value
     */
    protected function valueIsNumber(string $value): bool
    {
        $numberRegex = '/^\-?[0-9]+$/';

        return (preg_match($numberRegex, $value) > 0);
    }

    /**
     * Parse a relative dimension
     *
     * @return string  0-100(w|h)
     */
    protected function parseRelativeDimension(string $dimension): string
    {
        $numberRegex = '/^([0-9]+)/';

        $number = [];
        preg_match($numberRegex, $dimension, $number);

        $number = current($number);

        $axisRegex = '/(w|h)/';

        $axis = [];
        preg_match($axisRegex, $dimension, $axis);

        $axis = current($axis);

        $number = max(0, $number);
        $number = min(100, $number);

        return sprintf('%s%s', $number, $axis);
    }

    /**
     * Parse either an absolute or relative dimension.
     *
     * Absolute dimensions are clamped to positive numbers, up to PHP_INT_MAX.
     * Relative dimension are contained within the range 0-100.
     *
     * If the provided $dimension is neither an integer nor a valid
     * relative dimension, an InvalidDimensionException is thrown.
     *
     * @throws InvalidDimensionException
     */
    protected function parseDimension(int|string $dimension): int|string
    {
        $value = (string) $dimension;

        if ($this->dimensionIsRelative($value)) {
            return $this->parseRelativeDimension($value);
        }

        if ($this->valueIsNumber($value)) {
            // Dropping the sign gives the absolute value without arithmetic, and casting a numeric
            // string saturates at PHP_INT_MAX, where casting the float that abs() returns would wrap and warn.
            return (int) ltrim($value, '-');
        }

        throw new InvalidDimensionException();
    }
}