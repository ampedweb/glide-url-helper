<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Values;

use AmpedWeb\GlideUrl\Exceptions\InvalidDimensionException;

/**
 * A size or offset in one of the forms Glide reads for watermarks and borders.
 *
 * An absolute dimension is a non-negative integer, or a string of digits, stored as an integer and saturating at
 * PHP_INT_MAX. A relative dimension is a percentage of the image width (`50w`) or height (`25h`), stored as a
 * string with its leading zeros dropped, because Glide cannot read `007w`, and clamped to 100.
 *
 * A negative value, a decimal and a sign are rejected. Zero is accepted, but Glide reads an absolute zero as no
 * value: a zero size is ignored, and a zero offset places the watermark as no offset does.
 */
final class Dimension
{
    /**
     * @param int|string $value The dimension as Glide receives it: an integer when absolute, a string when relative.
     */
    private function __construct(public readonly int|string $value)
    {
    }

    /**
     * @throws InvalidDimensionException If the dimension is neither absolute nor relative.
     */
    public static function parse(int|string $dimension): self
    {
        $text = (string) $dimension;

        if (preg_match('/^([0-9]+)([wh])\z/', $text, $matches) === 1) {
            return new self(sprintf('%d%s', min(100, self::saturatingInt($matches[1])), $matches[2]));
        }

        if (preg_match('/^[0-9]+\z/', $text) !== 1) {
            throw new InvalidDimensionException(sprintf(
                '"%s" is not a Glide dimension: expected a non-negative integer, or a percentage of the width or '
                . 'height such as "50w" or "25h".',
                $text,
            ));
        }

        return new self(self::saturatingInt($text));
    }

    /**
     * A cast alone saturates only while the digits still fit a float: past that it gives 0, so a string with more
     * significant digits than PHP_INT_MAX is saturated by its length before any cast.
     */
    private static function saturatingInt(string $digits): int
    {
        $significant = ltrim($digits, '0');

        return strlen($significant) > strlen((string) PHP_INT_MAX) ? PHP_INT_MAX : (int) $significant;
    }
}
