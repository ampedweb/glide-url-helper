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
}
