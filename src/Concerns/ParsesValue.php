<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Concerns;

/**
 * Lets a string-backed enum accept either one of its cases or the case's Glide value, so builder methods keep
 * accepting the documented strings alongside the enum.
 */
trait ParsesValue
{
    public static function tryParse(self|string $value): ?self
    {
        if ($value instanceof self) {
            return $value;
        }

        return self::tryFrom($value);
    }

    /**
     * The message for the exception a setter throws when a value is no case of this enum. It names the value, what
     * it was meant to be and every value Glide accepts, so that each setter words its rejection the same way.
     *
     * @param string $noun What the value was meant to be, as in "filter" or "crop position".
     */
    public static function invalidValueMessage(self|string $value, string $noun): string
    {
        return sprintf(
            '"%s" is not a Glide %s: expected one of "%s".',
            $value instanceof self ? $value->value : $value,
            $noun,
            implode('", "', array_column(self::cases(), 'value')),
        );
    }
}
