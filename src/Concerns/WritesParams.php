<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Concerns;

/**
 * Gives every setter the same way to write a Glide parameter, so that calling a setter with no argument clears its
 * parameter in one place rather than in each trait.
 */
trait WritesParams
{
    /**
     * A null value removes the parameter, so the Glide server uses a value from its defaults or a preset where one
     * is set, and Glide's own default otherwise.
     */
    private function setOrClearParam(string $key, string|int|float|null $value): void
    {
        if ($value === null) {
            unset($this->buildParams[$key]);

            return;
        }

        $this->buildParams[$key] = $value;
    }

    /**
     * A value inside the range is returned as given, so an integer stays an integer and a float keeps its fraction.
     * NAN compares false against both bounds, so it is sent to the minimum before the comparisons can miss it.
     *
     * @template T of int|float
     *
     * @param T $value
     * @param T $min
     * @param T $max
     *
     * @return T
     */
    private function clamp(int|float $value, int|float $min, int|float $max): int|float
    {
        if (is_float($value) && is_nan($value)) {
            return $min;
        }

        if ($value < $min) {
            return $min;
        }

        if ($value > $max) {
            return $max;
        }

        return $value;
    }
}
