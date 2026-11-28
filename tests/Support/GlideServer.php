<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Support;

use AmpedWeb\GlideUrl\Tests\TestCase;
use GdImage;
use League\Glide\Server;
use League\Glide\ServerFactory;
use League\Glide\Signatures\Signature;
use League\Glide\Signatures\SignatureException;
use RuntimeException;

/**
 * Renders a builder URL through a real Glide server on the GD driver, the way an application serving the URL
 * would: the signature is checked first, then the image is made from a generated source.
 *
 * The source is a 200x100 PNG served at TestCase::IMAGE_PATH, coloured by position (red rises left to right,
 * green top to bottom, blue is fixed at 128), so that adjustments change pixels. The watermark is a 40x20
 * PNG of solid red (0xFF0000) served at WATERMARK_PATH, a colour the source never contains.
 */
final class GlideServer
{
    public const string WATERMARK_PATH = 'mark.png';

    private const int SOURCE_WIDTH = 200;
    private const int SOURCE_HEIGHT = 100;
    private const int WATERMARK_WIDTH = 40;
    private const int WATERMARK_HEIGHT = 20;
    private const int WATERMARK_COLOUR = 0xFF0000;

    private readonly Server $server;

    /**
     * Writes the source and the watermark under .phpunit.cache/glide-harness/, creating the directories when
     * missing. Both are rewritten on every construction so a change to how they are drawn is always served.
     *
     * @param array<string, string|int> $defaults Parameters the server applies to every image, as an application
     *                                            sets them in Glide's `defaults` option. A URL value overrides one.
     */
    public function __construct(array $defaults = [])
    {
        $directory = dirname(__DIR__, 2) . '/.phpunit.cache/glide-harness';
        $sourceDirectory = $directory . '/source';
        $watermarkDirectory = $directory . '/watermarks';

        $this->writePng($sourceDirectory . '/' . TestCase::IMAGE_PATH, $this->drawSource());
        $this->writePng($watermarkDirectory . '/' . self::WATERMARK_PATH, $this->drawWatermark());

        $this->server = ServerFactory::create([
            'driver' => 'gd',
            'source' => $sourceDirectory,
            'cache' => $directory . '/cache',
            'watermarks' => $watermarkDirectory,
            'base_url' => TestCase::BASE_URL,
            'defaults' => $defaults,
        ]);
    }

    /**
     * Returns the image Glide serves for the URL. The rendered file is removed from the cache once read, so a
     * later render of the same URL is made afresh.
     *
     * @throws SignatureException When the URL's signature does not match its path and parameters.
     */
    public function render(string $url): GdImage
    {
        $path = parse_url($url, PHP_URL_PATH);
        if (!is_string($path)) {
            throw new RuntimeException(sprintf('The URL "%s" has no path.', $url));
        }

        $params = $this->queryParams($url);
        new Signature(TestCase::SIGNATURE_KEY)->validateRequest($path, $params);

        $cache = $this->server->getCache();
        // A run killed between rendering and the delete below leaves a file that Glide serves instead of rendering.
        $cache->delete($this->server->getCachePath($path, $params));

        $cachedPath = $this->server->makeImage($path, $params);
        $rendered = $cache->read($cachedPath);
        $cache->delete($cachedPath);

        return imagecreatefromstring($rendered)
            ?: throw new RuntimeException(sprintf('Glide returned an image GD cannot read for "%s".', $url));
    }

    /**
     * @return array<string, mixed>
     */
    private function queryParams(string $url): array
    {
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

        $params = [];
        foreach ($query as $key => $value) {
            $params[(string) $key] = $value;
        }

        return $params;
    }

    private function drawSource(): GdImage
    {
        $image = $this->blankImage(self::SOURCE_WIDTH, self::SOURCE_HEIGHT);

        for ($x = 0; $x < self::SOURCE_WIDTH; $x++) {
            for ($y = 0; $y < self::SOURCE_HEIGHT; $y++) {
                $red = intdiv($x * 255, self::SOURCE_WIDTH - 1);
                $green = intdiv($y * 255, self::SOURCE_HEIGHT - 1);
                // A true-colour GD image takes a colour as 0xRRGGBB. Red stops short of 255 where green is 0
                // and blue is 128, so the watermark's pure red never occurs here.
                imagesetpixel($image, $x, $y, ($red << 16) | ($green << 8) | 128);
            }
        }

        return $image;
    }

    private function drawWatermark(): GdImage
    {
        $image = $this->blankImage(self::WATERMARK_WIDTH, self::WATERMARK_HEIGHT);
        imagefilledrectangle(
            $image,
            0,
            0,
            self::WATERMARK_WIDTH - 1,
            self::WATERMARK_HEIGHT - 1,
            self::WATERMARK_COLOUR
        );

        return $image;
    }

    /**
     * @param int<1, max> $width
     * @param int<1, max> $height
     */
    private function blankImage(int $width, int $height): GdImage
    {
        return imagecreatetruecolor($width, $height)
            ?: throw new RuntimeException(sprintf('GD could not create a %dx%d image.', $width, $height));
    }

    private function writePng(string $file, GdImage $image): void
    {
        $directory = dirname($file);
        if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
            throw new RuntimeException(sprintf('Could not create the directory "%s".', $directory));
        }

        if (!imagepng($image, $file)) {
            throw new RuntimeException(sprintf('Could not write "%s".', $file));
        }
    }
}
