<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Enums\Format;
use AmpedWeb\GlideUrl\Tests\TestCase;
use League\Glide\Api\Encoder;

class FormatTest extends TestCase
{
    public function testFormatParsesItsGlideValueIntoTheCase(): void
    {
        $this->assertSame(Format::JpegXl, Format::tryParse('jxl'));
    }

    // Fails when a Glide upgrade adds or drops a format, so the enum is kept in step with it.
    public function testFormatListsExactlyTheFormatsGlideSupports(): void
    {
        $values = array_map(fn (Format $format): string => $format->value, Format::cases());
        $supported = array_keys(Encoder::supportedFormats());

        sort($values);
        sort($supported);

        $this->assertSame($supported, $values);
    }
}
