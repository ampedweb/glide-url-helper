<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl;

use AmpedWeb\GlideUrl\Can\HasAdjustments;
use AmpedWeb\GlideUrl\Can\HasBackground;
use AmpedWeb\GlideUrl\Can\HasBorder;
use AmpedWeb\GlideUrl\Can\HasCrop;
use AmpedWeb\GlideUrl\Can\HasEffects;
use AmpedWeb\GlideUrl\Can\HasEncode;
use AmpedWeb\GlideUrl\Can\HasFlip;
use AmpedWeb\GlideUrl\Can\HasOrientation;
use AmpedWeb\GlideUrl\Can\HasPixelDensity;
use AmpedWeb\GlideUrl\Can\HasSize;
use AmpedWeb\GlideUrl\Can\HasWatermarks;
use AmpedWeb\GlideUrl\Concerns\WritesParams;
use Closure;
use League\Glide\Urls\UrlBuilder;
use Stringable;

final class FluentUrlBuilder implements Stringable
{
    use HasOrientation, HasFlip, HasCrop, HasSize, HasPixelDensity, HasAdjustments, HasEffects, HasBorder, HasWatermarks, HasBackground, HasEncode;
    use WritesParams;

    /**
     * The filepath of our image being manipulated
     */
    private string $path;

    private UrlBuilder $urlBuilder;

    /**
     * @var array<string, mixed>
     */
    private array $buildParams = [];

    /**
     * @var (Closure(string): (string|Stringable))|null
     */
    private ?Closure $pathClosure = null;

    /**
     * @var (Closure(string): (string|Stringable))|null
     */
    private ?Closure $urlClosure = null;

    public function __construct(UrlBuilder $urlBuilder)
    {
        $this->urlBuilder = $urlBuilder;
    }

    /**
     * Set the path of the source image. Parameters set before are kept, so one configuration can be applied to
     * several images; call build() first to start from none.
     */
    public function setPath(string $path): static
    {
        $this->path = $path;
        return $this;
    }

    /**
     * @param Closure(string): (string|Stringable) $pathClosure
     */
    public function setPathClosure(Closure $pathClosure): static
    {
        $this->pathClosure = $pathClosure;
        return $this;
    }

    /**
     * @param Closure(string): (string|Stringable) $urlClosure
     */
    public function setUrlClosure(Closure $urlClosure): static
    {
        $this->urlClosure = $urlClosure;
        return $this;
    }


    public function getPath(): string
    {

        $pathClosure = $this->pathClosure;

        if ($pathClosure instanceof Closure) {
            return $this->closureResultToString($pathClosure($this->path));
        }

        return $this->path;

    }



    /**
     * Parse either single or multiple presets
     *
     * @param string|array<int, string> $presets
     *
     * @return array<string, string>
     */
    private function parsePresets(string|array $presets): array
    {
        // Glide matches each name against its presets and skips one it does not know, the empty name included.
        $names = array_filter((array) $presets, static fn (string $name): bool => $name !== '');

        return $names === [] ? [] : ['p' => implode(',', $names)];
    }

    /**
     * Replace every parameter set before with one or more Glide presets and the given parameters
     *
     * The presets are written to `p`, which wins over a `p` in $params. An empty name is skipped, so an empty
     * string, an empty list or a list of empty strings writes no `p` of its own, and a `p` in $params then stays.
     * A string is one name and is sent as given, commas included.
     *
     * @param string|array<int, string> $presets
     * @param array<string, mixed>      $params
     */
    public function preset(string|array $presets, array $params = []): static
    {
        $this->buildParams = $this->parsePresets($presets) + $params;
        return $this;
    }


    /**
     * @param array<string, mixed> $params
     */
    private function buildUrl(string $path, array $params): string
    {

        $url = $this->urlBuilder->getUrl($path, $params);

        $urlClosure = $this->urlClosure;

        if ($urlClosure instanceof Closure) {
            return $this->closureResultToString($urlClosure($url));
        }

        return $url;
    }

    /**
     * Framework integrations return string helper objects from their closures (Laravel's Str::of(), for example),
     * which strict types would reject at a string return, so they are converted here explicitly.
     */
    private function closureResultToString(string|Stringable $result): string
    {
        return $result instanceof Stringable ? (string) $result : $result;
    }

    /**
     * Get a URL built from the given parameters only
     *
     * Parameters set on the builder are ignored, and stay set for a later url().
     *
     * @param array<string, mixed> $params
     */
    public function custom(array $params = []): string
    {
        return $this->buildUrl($this->getPath(), $params);
    }


    /*
     * Fluent Interface Functions
     */


    /**
     * Start building an image configuration by removing every parameter set before. The path is kept.
     */
    public function build(): static
    {
        $this->buildParams = [];

        return $this;
    }

    /**
     * Create a clone of the current URL Builder
     */
    public function clone(): static
    {
        return clone($this);
    }

    /**
     * Get the URL to your image after building the configuration
     */
    public function url(): string
    {
        return $this->buildUrl($this->getPath(), $this->buildParams);
    }

    /**
     * Get the current set of image builder parameters
     *
     * @return array<string, mixed>
     */
    public function getParams(): array
    {
        return $this->buildParams;
    }

    public function __toString(): string
    {
        return $this->url();
    }
}
