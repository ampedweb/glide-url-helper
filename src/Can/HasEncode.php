<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

/**
 * Trait Encode
 *
 * @see https://glide.thephpleague.com/1.0/api/encode/
 * @package AmpedWeb\GlideUrl\Can
 */
trait HasEncode
{
    /**
     * Encode the image to AVIF
     */
    public function avif(?int $quality = null): static
    {
        $this->buildParams['fm'] = 'avif';
        return $this->quality($quality);
    }

    /**
     * Encode the image to GIF
     */
    public function gif(?int $quality = null): static
    {
        $this->buildParams['fm'] = 'gif';
        return $this->quality($quality);
    }

    /**
     * Encode the image to HEIC. The GD driver cannot encode it, so use Imagick or vips.
     */
    public function heic(?int $quality = null): static
    {
        $this->buildParams['fm'] = 'heic';
        return $this->quality($quality);
    }

    /**
     * Encode the image to JPEG
     */
    public function jpeg(?int $quality = null): static
    {
        $this->buildParams['fm'] = 'jpg';
        return $this->quality($quality);
    }

    /**
     * Encode the image to Progressive JPEG
     */
    public function pjpeg(?int $quality = null): static
    {
        $this->buildParams['fm'] = 'pjpg';
        return $this->quality($quality);
    }

    /**
     * Encode the image to JPEG XL. Needs Glide 4.2 or later; the GD driver cannot encode it, so use Imagick or vips.
     */
    public function jxl(?int $quality = null): static
    {
        $this->buildParams['fm'] = 'jxl';
        return $this->quality($quality);
    }

    /**
     * Encode the image to PNG
     */
    public function png(?int $quality = null): static
    {
        $this->buildParams['fm'] = 'png';
        return $this->quality($quality);
    }

    /**
     * Encode the image to TIFF. The GD driver cannot encode it, so use Imagick or vips.
     */
    public function tiff(?int $quality = null): static
    {
        $this->buildParams['fm'] = 'tiff';
        return $this->quality($quality);
    }

    /**
     * Encode the image to WebP
     */
    public function webp(?int $quality = null): static
    {
        $this->buildParams['fm'] = 'webp';
        return $this->quality($quality);
    }

    /**
     * Defines the quality of the image.  Use values between 0 and 100.
     */
    public function quality(?int $quality = null): static
    {
        unset($this->buildParams['q']);

        if ($quality !== null) {
            $this->buildParams['q'] = $quality;
        }

        return $this;
    }
}
