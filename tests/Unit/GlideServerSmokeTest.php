<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Tests\Support\GlideServer;
use AmpedWeb\GlideUrl\Tests\TestCase;
use League\Glide\Signatures\SignatureException;

class GlideServerSmokeTest extends TestCase
{
    public function testAnUnmodifiedUrlRendersAtTheSourceSize(): void
    {
        $image = new GlideServer()->render($this->glideUrl->url());

        $this->assertSame(200, imagesx($image));
        $this->assertSame(100, imagesy($image));
    }

    public function testATamperedSignatureIsRejected(): void
    {
        $url = preg_replace('/([?&]s=)[0-9a-f]+/', '${1}00000000000000000000000000000000', $this->glideUrl->url());
        $this->assertIsString($url);

        $this->expectException(SignatureException::class);
        $this->expectExceptionMessage('Signature is not valid.');

        new GlideServer()->render($url);
    }

    public function testTheWatermarkIsServed(): void
    {
        $image = new GlideServer()->render($this->glideUrl->mark(GlideServer::WATERMARK_PATH)->url());

        // Glide places a watermark bottom-right by default, and the watermark is the only red in the render.
        $this->assertSame(0xFF0000, imagecolorat($image, 199, 99));
        $this->assertSame(0xFF0000, imagecolorat($image, 160, 80));
        $this->assertNotSame(0xFF0000, imagecolorat($image, 159, 79));
    }
}
