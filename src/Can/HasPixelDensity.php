<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

/**
 * @link https://glide.thephpleague.com/4.0/api/pixel-density/
 */
trait HasPixelDensity
{
    /**
     * Set the device pixel ratio
     *
     * The device pixel ratio converts CSS pixels to device pixels, so that an image displays at the correct pixel
     * density on high-density screens such as Retina displays. Glide multiplies the output width and height by
     * $ratio; with neither set, it multiplies the source image's own size.
     *
     * @param int|float|null $ratio Clamped to 1 to 8, with a fraction such as 1.5 kept. No argument removes the
     *                              parameter, so Glide uses its default of 1.
     */
    public function dpr(int|float|null $ratio = null): static
    {
        $this->setOrClearParam('dpr', $ratio === null ? null : $this->clamp($ratio, 1, 8));

        return $this;
    }
}
