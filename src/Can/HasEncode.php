<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Can;

use AmpedWeb\GlideUrl\Enums\Format;
use AmpedWeb\GlideUrl\Exceptions\InvalidFormatException;

/**
 * Each format method sets the format and replaces the quality, so a format method called without a quality clears
 * one set earlier; pass the quality to the format method, or call quality() after it. format() and quality() each
 * write only their own parameter.
 *
 * @see https://glide.thephpleague.com/4.0/api/encode/
 */
trait HasEncode
{
    public function avif(?int $quality = null): static
    {
        return $this->encodeAs(Format::Avif, $quality);
    }

    /**
     * Encode the image to GIF. Glide 4.2 does not pass a quality to the GIF encoder, so $quality has no effect on
     * the image.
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

    public function jpeg(?int $quality = null): static
    {
        return $this->encodeAs(Format::Jpeg, $quality);
    }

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
     * Encode the image to PNG. Glide 4.2 does not pass a quality to the PNG encoder, so $quality has no effect on
     * the image.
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

    public function webp(?int $quality = null): static
    {
        return $this->encodeAs(Format::Webp, $quality);
    }

    /**
     * Set the output format from a case or its Glide value, leaving the quality as it is. No argument removes the
     * parameter, so Glide keeps the source image's format, or encodes to JPEG when it cannot encode that format.
     *
     * @throws InvalidFormatException When a string matches no format.
     */
    public function format(Format|string|null $format = null): static
    {
        $parsedFormat = is_string($format) ? $this->parseFormat($format) : $format;

        $this->setOrClearParam('fm', $parsedFormat?->value);

        return $this;
    }

    /**
     * Set the quality, clamped to 0 to 100, because Glide discards a value outside that range. No argument removes
     * the parameter, so Glide uses its default.
     */
    public function quality(?int $quality = null): static
    {
        $this->setOrClearParam('q', $quality === null ? null : $this->clamp($quality, 0, 100));

        return $this;
    }

    private function encodeAs(Format $format, ?int $quality): static
    {
        return $this->format($format)->quality($quality);
    }

    private function parseFormat(string $format): Format
    {
        return Format::tryFrom($format) ?? throw new InvalidFormatException(sprintf(
            '"%s" is not a Glide format: expected one of %s.',
            $format,
            implode(', ', array_map(fn (Format $case): string => $case->value, Format::cases())),
        ));
    }
}
