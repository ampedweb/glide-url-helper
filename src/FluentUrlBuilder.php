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
use Closure;
use League\Glide\Urls\UrlBuilder;
use Stringable;

class FluentUrlBuilder implements Stringable
{
    use HasOrientation, HasFlip, HasCrop, HasSize, HasPixelDensity, HasAdjustments, HasEffects, HasBorder, HasWatermarks, HasBackground, HasEncode;

    /**
     * The filepath of our image being manipulated
     */
    protected string $path;

    protected UrlBuilder $urlBuilder;

    /**
     * @var array<string, mixed>
     */
    protected array $buildParams = [];

    /**
     * @var (Closure(string): (string|Stringable))|null
     */
    protected ?Closure $pathClosure = null;

    /**
     * @var (Closure(string): (string|Stringable))|null
     */
    protected ?Closure $urlClosure = null;

    /**
     * GlideUrl constructor.
     */
    public function __construct(UrlBuilder $urlBuilder)
    {
        $this->urlBuilder = $urlBuilder;
    }


    public function setPath(string $path): FluentUrlBuilder
    {
        $this->path = $path;
        return $this;
    }

    /**
     * @param Closure(string): (string|Stringable) $pathClosure
     */
    public function setPathClosure(Closure $pathClosure): FluentUrlBuilder
    {
        $this->pathClosure = $pathClosure;
        return $this;
    }

    /**
     * @param Closure(string): (string|Stringable) $urlClosure
     */
    public function setUrlClosure(Closure $urlClosure): FluentUrlBuilder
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
    protected function parsePresets(string|array $presets): array
    {

        if (is_array($presets)) {
            return ['p' => implode(',', $presets)];
        }

        return ['p' => $presets];

    }

    /**
     * Start building an image URL based on a preset
     *
     * @param string|array<int, string> $presets
     * @param array<string, mixed>      $params
     */
    public function preset(string|array $presets, array $params = []): FluentUrlBuilder
    {
        $this->buildParams = array_merge($this->parsePresets($presets), $params);
        return $this;
    }


    /**
     * @param array<string, mixed> $params
     */
    protected function buildUrl(string $path, array $params): string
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
    protected function closureResultToString(string|Stringable $result): string
    {
        return $result instanceof Stringable ? (string) $result : $result;
    }

    /**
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
     * Start building an image configuration
     */
    public function build(): FluentUrlBuilder
    {
        $this->buildParams = [];

        return $this;
    }

    /**
     * Create a clone of the current URL Builder
     */
    public function clone(): FluentUrlBuilder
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
