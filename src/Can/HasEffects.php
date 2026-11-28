<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidFilterException;
use AmpedWeb\GlideUrl\Enums\Filter;

/**
 * Blur, pixelation and colour filters. With no argument each setter removes its parameter, and Glide then skips
 * that effect.
 *
 * @link https://glide.thephpleague.com/4.0/api/effects/
 */
trait HasEffects
{
    /**
     * Adds a blur effect to the image.
     *
     * @param int|null $blur Clamped to 0 to 100, where 0 is no change. No argument removes the parameter.
     */
    public function blur(?int $blur = null): static
    {
        $this->setOrClearParam('blur', $blur === null ? null : $this->clamp($blur, 0, 100));

        return $this;
    }

    /**
     * Applies a pixelation effect to the image.
     *
     * @param int|null $pixelation The size of each block in pixels, clamped to 1 to 1000, because Glide fails on a
     *                             size of 0. No argument removes the parameter.
     */
    public function pixel(?int $pixelation = null): static
    {
        $this->setOrClearParam('pixel', $pixelation === null ? null : $this->clamp($pixelation, 1, 1000));

        return $this;
    }

    /**
     * Alias of pixel().
     *
     * @param int|null $pixelation The size of each block in pixels, clamped to 1 to 1000. No argument removes the
     *                             parameter.
     *
     * @see HasEffects::pixel()
     */
    public function pixelate(?int $pixelation = null): static
    {
        return $this->pixel($pixelation);
    }

    /**
     * Applies a filter effect to the image.
     *
     * @param Filter|string|null $filter No argument removes the parameter. Otherwise a Filter case, or its value
     *                                  as a string:
     *                                  - Filter::Greyscale ('greyscale'),
     *                                  - Filter::Sepia ('sepia')
     *
     * @throws InvalidFilterException When a string matches no Filter case.
     */
    public function filt(Filter|string|null $filter = null): static
    {
        if ($filter === null) {
            unset($this->buildParams['filt']);
            return $this;
        }

        $parsedFilter = is_string($filter)
            ? Filter::tryParse($filter) ?? throw new InvalidFilterException(sprintf(
                '"%s" is not a Glide filter: expected one of "%s".',
                $filter,
                implode('", "', array_column(Filter::cases(), 'value')),
            ))
            : $filter;

        $this->buildParams['filt'] = $parsedFilter->value;

        return $this;
    }

    /**
     * Alias of filt().
     *
     * @param Filter|string|null $filter No argument removes the parameter. Otherwise a Filter case, or its value
     *                                  as a string:
     *                                  - Filter::Greyscale ('greyscale'),
     *                                  - Filter::Sepia ('sepia')
     *
     * @throws InvalidFilterException When a string matches no Filter case.
     *
     * @see HasEffects::filt()
     */
    public function filter(Filter|string|null $filter = null): static
    {
        return $this->filt($filter);
    }
}
