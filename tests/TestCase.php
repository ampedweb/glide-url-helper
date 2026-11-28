<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests;

use AmpedWeb\GlideUrl\FluentUrlBuilder;
use League\Glide\Urls\UrlBuilderFactory;

class TestCase extends \PHPUnit\Framework\TestCase
{
    // Shared with the render harness in tests/Support/GlideServer.php, which must sign, route and serve
    // exactly what the builder below produces.
    public const string SIGNATURE_KEY = 'v-LK4WCdhcfcc%jt*VC2cj%nVpu+xQKvLUA%H86kRVk_4bgG8&CWM#k*b_7MUJpmTc=4GFmKFp7=K%67je-skxC5vz+r#xT?62tT?Aw%FtQ4Y3gvnwHTwqhxUh89wCa_';
    public const string BASE_URL = '/img/';
    public const string IMAGE_PATH = 'foo.png';

    protected FluentUrlBuilder $glideUrl;

    protected function setUp(): void
    {
        $urlBuilder = UrlBuilderFactory::create(self::BASE_URL, self::SIGNATURE_KEY);

        $this->glideUrl = (new FluentUrlBuilder($urlBuilder))->setPath(self::IMAGE_PATH);
    }
}
