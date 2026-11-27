<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Enums\Format;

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
        return $this->encodeAs(Format::Avif, $quality);
    }

    /**
     * Encode the image to GIF
     */
    public function gif(?int $quality = null): static
    {
        return $this->encodeAs(Format::Gif, $quality);
    }

    /**
     * Encode the image to HEIC. The GD driver cannot encode it, so use Imagick or vips.
     */
    public function heic(?int $quality = null): static
    {
        return $this->encodeAs(Format::Heic, $quality);
    }

    /**
     * Encode the image to JPEG
     */
    public function jpeg(?int $quality = null): static
    {
        return $this->encodeAs(Format::Jpeg, $quality);
    }

    /**
     * Encode the image to Progressive JPEG
     */
    public function pjpeg(?int $quality = null): static
    {
        return $this->encodeAs(Format::ProgressiveJpeg, $quality);
    }

    /**
     * Encode the image to JPEG XL. Needs Glide 4.2 or later; the GD driver cannot encode it, so use Imagick or vips.
     */
    public function jxl(?int $quality = null): static
    {
        return $this->encodeAs(Format::JpegXl, $quality);
    }

    /**
     * Encode the image to PNG
     */
    public function png(?int $quality = null): static
    {
        return $this->encodeAs(Format::Png, $quality);
    }

    /**
     * Encode the image to TIFF. The GD driver cannot encode it, so use Imagick or vips.
     */
    public function tiff(?int $quality = null): static
    {
        return $this->encodeAs(Format::Tiff, $quality);
    }

    /**
     * Encode the image to WebP
     */
    public function webp(?int $quality = null): static
    {
        return $this->encodeAs(Format::Webp, $quality);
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

    /**
     * Sets Glide's format parameter and replaces the quality, so a format call without a quality
     * clears one set earlier.
     */
    private function encodeAs(Format $format, ?int $quality): static
    {
        $this->buildParams['fm'] = $format->value;
        return $this->quality($quality);
    }
}
