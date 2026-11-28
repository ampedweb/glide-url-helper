<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Exceptions\InvalidFitException;
use AmpedWeb\GlideUrl\Exceptions\InvalidSizeException;
use AmpedWeb\GlideUrl\Enums\Crop;
use AmpedWeb\GlideUrl\Enums\Fit;

/**
 * @link https://glide.thephpleague.com/4.0/api/size/
 */
trait HasSize
{
    /**
     * Sets how the image is fitted to its target dimensions.
     *
     * Glide reads `crop`, `cover` and every crop position as `cover`, cropping to the position given.
     *
     * @param Fit|Crop|string|null $option A Fit case, a Crop position, or the value of either as a string:
     *                                     - Fit::Contain ('contain'),
     *                                     - Fit::Max ('max'),
     *                                     - Fit::Fill ('fill'),
     *                                     - Fit::FillMax ('fill-max'),
     *                                     - Fit::Stretch ('stretch'),
     *                                     - Fit::Crop ('crop'),
     *                                     - Fit::Cover ('cover'),
     *                                     - any Crop case, such as Crop::TopLeft ('crop-top-left').
     *                                     No argument removes the parameter, so Glide uses its default of
     *                                     `contain`.
     *
     * @see \AmpedWeb\GlideUrl\Enums\Fit
     * @see \AmpedWeb\GlideUrl\Enums\Crop
     *
     * @throws InvalidFitException When a string is neither a fit nor a crop position.
     */
    public function fit(Fit|Crop|string|null $option = null): static
    {
        $this->setOrClearParam('fit', $option === null ? null : $this->resolveFit($option)->value);

        return $this;
    }

    /**
     * Sets the width of the image, in pixels.
     *
     * No argument removes the parameter.
     *
     * @throws InvalidSizeException When $width is zero or negative.
     */
    public function width(?int $width = null): static
    {
        $this->setOrClearParam('w', $width === null ? null : $this->positiveSize($width));

        return $this;
    }

    /**
     * Sets the height of the image, in pixels.
     *
     * No argument removes the parameter.
     *
     * @throws InvalidSizeException When $height is zero or negative.
     */
    public function height(?int $height = null): static
    {
        $this->setOrClearParam('h', $height === null ? null : $this->positiveSize($height));

        return $this;
    }

    /**
     * Sets the width and height of the image, in pixels.
     *
     * An argument left out removes its parameter: with no $width only the height is set, with no $height only the
     * width is set, and with neither both are removed, so Glide keeps the source image's own size.
     *
     * @throws InvalidSizeException When either is zero or negative.
     */
    public function size(?int $width = null, ?int $height = null): static
    {
        // The height is checked before the width is written, so a rejected height leaves both as they were.
        $checkedHeight = $height === null ? null : $this->positiveSize($height);

        $this->width($width);
        $this->setOrClearParam('h', $checkedHeight);

        return $this;
    }

    /**
     * Glide ignores a size below 1, so a URL carrying one would not do what its caller asked.
     *
     * @throws InvalidSizeException
     */
    private function positiveSize(int $size): int
    {
        if ($size < 1) {
            throw new InvalidSizeException(
                sprintf('%d is not a Glide size: expected a positive number of pixels.', $size),
            );
        }

        return $size;
    }

    /**
     * @throws InvalidFitException
     */
    private function resolveFit(Fit|Crop|string $option): Fit|Crop
    {
        return Fit::tryResolve($option) ?? throw new InvalidFitException(sprintf(
            '"%s" is not a Glide fit: expected a Fit case, a Crop position, or the value of either.',
            is_string($option) ? $option : $option->value,
        ));
    }
}
