<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

/**
 * Brightness, contrast, gamma and sharpness. With no argument each setter removes its parameter, and Glide then
 * skips that adjustment.
 *
 * @link https://glide.thephpleague.com/4.0/api/adjustments/
 */
trait HasAdjustments
{
    /**
     * Adjusts the image brightness.
     *
     * @param int|null $brightness Clamped to -100 to 100, where 0 is no change. No argument removes the parameter.
     */
    public function bri(?int $brightness = null): static
    {
        $this->setOrClearParam('bri', $brightness === null ? null : $this->clamp($brightness, -100, 100));

        return $this;
    }

    /**
     * Alias of bri().
     *
     * @param int|null $brightness Clamped to -100 to 100, where 0 is no change. No argument removes the parameter.
     *
     * @see HasAdjustments::bri()
     */
    public function brightness(?int $brightness = null): static
    {
        return $this->bri($brightness);
    }

    /**
     * Adjusts the image contrast.
     *
     * @param int|null $contrast Clamped to -100 to 100. No argument removes the parameter. On the GD driver a
     *                           contrast of 0 still changes some pixels by rounding, where no argument leaves them.
     */
    public function con(?int $contrast = null): static
    {
        $this->setOrClearParam('con', $contrast === null ? null : $this->clamp($contrast, -100, 100));

        return $this;
    }

    /**
     * Alias of con().
     *
     * @param int|null $contrast Clamped to -100 to 100. No argument removes the parameter.
     *
     * @see HasAdjustments::con()
     */
    public function contrast(?int $contrast = null): static
    {
        return $this->con($contrast);
    }

    /**
     * Adjusts the image gamma.
     *
     * @param float|null $gamma Clamped to 0.1 to 9.99, where 1.0 is no change. No argument removes the parameter.
     */
    public function gam(?float $gamma = null): static
    {
        $this->setOrClearParam('gam', $gamma === null ? null : $this->clamp($gamma, 0.1, 9.99));

        return $this;
    }

    /**
     * Alias of gam().
     *
     * @param float|null $gamma Clamped to 0.1 to 9.99, where 1.0 is no change. No argument removes the parameter.
     *
     * @see HasAdjustments::gam()
     */
    public function gamma(?float $gamma = null): static
    {
        return $this->gam($gamma);
    }

    /**
     * Sharpens the image.
     *
     * @param int|null $sharpness Clamped to 0 to 100, where 0 is no change. No argument removes the parameter.
     */
    public function sharp(?int $sharpness = null): static
    {
        $this->setOrClearParam('sharp', $sharpness === null ? null : $this->clamp($sharpness, 0, 100));

        return $this;
    }

    /**
     * Alias of sharp().
     *
     * @param int|null $sharpness Clamped to 0 to 100, where 0 is no change. No argument removes the parameter.
     *
     * @see HasAdjustments::sharp()
     */
    public function sharpen(?int $sharpness = null): static
    {
        return $this->sharp($sharpness);
    }
}
