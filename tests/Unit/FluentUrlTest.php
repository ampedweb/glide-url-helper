<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Enums\Border;
use AmpedWeb\GlideUrl\Enums\Filter;
use AmpedWeb\GlideUrl\Enums\Fit;
use AmpedWeb\GlideUrl\Enums\Rotate;
use AmpedWeb\GlideUrl\Tests\TestCase;
use Stringable;
use TypeError;

class FluentUrlTest extends TestCase
{

    public function testPresetsMethod(): void
    {
        $this->glideUrl->preset('small', ['w' => 100]);

        $this->assertEquals('small', $this->glideUrl->getParams()['p']);
        $this->assertEquals(100, $this->glideUrl->getParams()['w']);
    }

    public function testPresetsMethodWitjArrau(): void
    {
        $presetArray = ['small', 'large'];

        $this->glideUrl->preset($presetArray, ['w' => 100]);

        $this->assertEquals('small,large', $this->glideUrl->getParams()['p']);

        $this->assertEquals(100, $this->glideUrl->getParams()['w']);
    }

    public function testBuildMethodIsFluent(): void
    {
        $this->assertEquals($this->glideUrl, $this->glideUrl->build());
        $this->assertEmpty($this->glideUrl->getParams());
    }

    public function testCustomMethod(): void
    {
        $customArray = ['w' => 40, 'h' => 40, 'fm' => 'webp'];
        $expectedPath = '/img/foo.png';

        $customUrl = $this->glideUrl->custom($customArray);

        //Parse the URL query string into an array
        $query = parse_url($customUrl, PHP_URL_QUERY);
        $this->assertIsString($query);
        parse_str($query, $queryParams);

        //Check query params match
        foreach ($customArray as $paramKey => $paramVal) {
            $this->assertEquals($paramVal, $queryParams[$paramKey]);
        }

        //Check base path matches
        $this->assertEquals($expectedPath, parse_url($customUrl, PHP_URL_PATH));
    }

    public function testUrlMethod(): void
    {
        $url = $this->glideUrl->width(40)->height(50)->fit('crop')->webp()->url();

        $this->assertStringContainsString('fm=webp', $url);
    }

    public function testSetAndGetPath(): void
    {
        $path = 'foo.png';
        $this->glideUrl->setPath($path);
        $this->assertEquals($path, $this->glideUrl->getPath());
    }

    public function testBuiltParamsArrayIsInitialised(): void
    {
        $this->assertSame([], $this->glideUrl->getParams());
    }


    public function testPathClosure(): void
    {
        $this->glideUrl->setPathClosure(function (string $path): string {
            return 'bar' . $path;
        });

        $this->assertEquals('barfoo.png', $this->glideUrl->getPath());
    }

    public function testUrlClosure(): void
    {
        $this->glideUrl->setUrlClosure(function (string $url): string {
            return 'bar' . $url;
        });

        $path = parse_url($this->glideUrl->url(), PHP_URL_PATH);

        $this->assertIsString($path);
        $this->assertStringContainsString('bar', $path);
    }

    public function testPathClosureReturningANonStringRaisesTypeError(): void
    {
        // @phpstan-ignore argument.type (deliberately breaks the closure contract to prove it is enforced)
        $this->glideUrl->setPathClosure(function (string $path): int {
            return 123;
        });

        $this->expectException(TypeError::class);
        $this->glideUrl->getPath();
    }

    public function testUrlClosureReturningANonStringRaisesTypeError(): void
    {
        // @phpstan-ignore argument.type (deliberately breaks the closure contract to prove it is enforced)
        $this->glideUrl->setUrlClosure(function (string $url): int {
            return 123;
        });

        $this->expectException(TypeError::class);
        $this->glideUrl->url();
    }

    public function testPathClosureMayReturnAStringable(): void
    {
        $this->glideUrl->setPathClosure(function (string $path): Stringable {
            return $this->stringable('bar' . $path);
        });

        $this->assertSame('barfoo.png', $this->glideUrl->getPath());
    }

    public function testUrlClosureMayReturnAStringable(): void
    {
        $this->glideUrl->setUrlClosure(function (string $url): Stringable {
            return $this->stringable('bar' . $url);
        });

        $this->assertStringStartsWith('bar/img/foo.png', $this->glideUrl->url());
    }

    public function testStringCast(): void
    {
        $this->glideUrl->setPath('foo');

        $this->assertEquals('/img/foo?s=7af3bd98ffed0ef0d402c2d33bd88b43', (string)$this->glideUrl);
    }

    public function testSubsequentOptionsOverrideExistingOnes(): void
    {
        // Source Filename
        $foo = $this->glideUrl->setPath('foo');
        $this->assertStringContainsString('/img/foo', $foo->url());

        $foo->setPath('bar');
        $this->assertStringContainsString('/img/bar', $foo->url());

        // Fit
        $foo->fit(Fit::Contain);
        $this->assertEquals(Fit::Contain->value, $foo->getParams()['fit']);

        $foo->fit(Fit::Crop);
        $this->assertEquals(Fit::Crop->value, $foo->getParams()['fit']);

        // Encoding
        $foo->jpeg(50);
        $this->assertEquals('jpg', $foo->getParams()['fm']);
        $this->assertEquals(50, $foo->getParams()['q']);

        $foo->png();
        $this->assertEquals('png', $foo->getParams()['fm']);
        $this->assertArrayNotHasKey('q', $foo->getParams());

        // Adjustments
        $foo->bri(1)->con(2)->gam(0.3)->sharp(4);
        $this->assertEquals(1, $foo->getParams()['bri']);
        $this->assertEquals(2, $foo->getParams()['con']);
        $this->assertEquals(0.3, $foo->getParams()['gam']);
        $this->assertEquals(4, $foo->getParams()['sharp']);

        $foo->bri(4)->con(3)->gam(0.2)->sharp(1);
        $this->assertEquals(4, $foo->getParams()['bri']);
        $this->assertEquals(3, $foo->getParams()['con']);
        $this->assertEquals(0.2, $foo->getParams()['gam']);
        $this->assertEquals(1, $foo->getParams()['sharp']);

        $foo->bri(2)->con(4)->gam(0.6)->sharp(8)->bri(3)->con(6)->gam(0.9);
        $this->assertEquals(3, $foo->getParams()['bri']);
        $this->assertEquals(6, $foo->getParams()['con']);
        $this->assertEquals(0.9, $foo->getParams()['gam']);
        $this->assertEquals(8, $foo->getParams()['sharp']);

        // Background
        $foo->bg('abc')->bg('def');
        $this->assertEquals('DEF', $foo->getParams()['bg']);

        // Border
        $foo->border(3, 'abc')->border(8, 'f00');
        $this->assertEquals(
            sprintf('%s,%s,%s', 8, 'F00', Border::Overlay->value),
            $this->glideUrl->getParams()['border']
        );

        // Crop
        $foo->crop(50, 50)->crop(25,75);
        $this->assertEquals(25, $foo->getParams()['w']);
        $this->assertEquals(75, $foo->getParams()['h']);
        $this->assertEquals(Fit::Crop->value, $foo->getParams()['fit']);

        $foo->crop(12, 34)->fit(Fit::Contain)->width(150)->height();
        $this->assertEquals(150, $foo->getParams()['w']);
        $this->assertEquals(Fit::Contain->value, $foo->getParams()['fit']);
        $this->assertArrayNotHasKey('h', $foo->getParams());

        // Width/Height/Size
        $foo->width(25)->height(25)->width();
        $this->assertEquals(25, $foo->getParams()['h']);
        $this->assertArrayNotHasKey('w', $foo->getParams());

        $foo->width(100)->height(200)->size(45);
        $this->assertEquals(45, $foo->getParams()['w']);
        $this->assertArrayNotHasKey('h', $foo->getParams());


        // Effects
        // Blur
        $foo->blur(25)->blur();
        $this->assertEquals(0, $foo->getParams()['blur']);

        // Pixel
        $foo->pixel(25)->pixel();
        $this->assertEquals(0, $foo->getParams()['pixel']);

        // Filt
        $foo->filt(Filter::Greyscale)->filter(Filter::Sepia);
        $this->assertEquals(Filter::Sepia->value, $foo->getParams()['filt']);

        // Orientation
        $foo->orientation(Rotate::Auto)->orientation(Rotate::R270);
        $this->assertEquals(Rotate::R270->value, $foo->getParams()['or']);

        // DPR
        $foo->dpr(5)->dpr(1);
        $this->assertEquals(1, $foo->getParams()['dpr']);

        // Watermarks
        $foo->mark('bar')->mark('baz');
        $this->assertEquals('baz', $foo->getParams()['mark']);

        $foo->markX(5)->markX(2);
        $this->assertEquals(2, $foo->getParams()['markx']);

        $foo->markY(8)->markY(4);
        $this->assertEquals(4, $foo->getParams()['marky']);

        $foo->markAlpha(30)->markAlpha(75);
        $this->assertEquals(75, $foo->getParams()['markalpha']);

        $foo->markFit(Fit::Crop)->markFit(Fit::Contain);
        $this->assertEquals(Fit::Contain->value, $foo->getParams()['markfit']);

        $foo->markPad('3w')->markPad('4h');
        $this->assertEquals('4h', $foo->getParams()['markpad']);

        $foo->markWidth(30)->markWidth(60);
        $this->assertEquals(60, $foo->getParams()['markw']);

        $foo->markHeight(20)->markHeight(50);
        $this->assertEquals(50, $foo->getParams()['markh']);
    }

    public function testCloningAGlideUrl(): void
    {
        $foo = $this->glideUrl->setPath('foo')->width(45)->fit(Fit::Contain)->jpeg();
        $bar = $foo->clone()->png()->width(120);

        $this->assertNotSame($foo, $bar);

        $this->assertEquals('png', $bar->getParams()['fm']);
        $this->assertEquals(120, $bar->getParams()['w']);

        $this->assertEquals('jpg', $foo->getParams()['fm']);
        $this->assertEquals(45, $foo->getParams()['w']);
    }

    private function stringable(string $value): Stringable
    {
        return new class($value) implements Stringable {
            public function __construct(private string $value)
            {
            }

            public function __toString(): string
            {
                return $this->value;
            }
        };
    }
}