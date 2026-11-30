<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Enums\Fit;
use AmpedWeb\GlideUrl\FluentUrlBuilder;
use AmpedWeb\GlideUrl\Tests\TestCase;
use Error;
use League\Glide\Signatures\SignatureFactory;
use League\Glide\Urls\UrlBuilderFactory;
use PHPUnit\Framework\Attributes\TestWith;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use Stringable;
use TypeError;

class FluentUrlTest extends TestCase
{
    /**
     * Separate from the base test case's key, so these tests build and validate their own signed URLs.
     */
    private const string SIGNING_KEY = 'fluent-url-test-signing-key';

    public function testPresetsMethod(): void
    {
        $this->glideUrl->preset('small', ['w' => 100]);

        $this->assertSame('small', $this->glideUrl->getParams()['p']);
        $this->assertSame(100, $this->glideUrl->getParams()['w']);
    }

    public function testPresetsMethodWithArray(): void
    {
        $presetArray = ['small', 'large'];

        $this->glideUrl->preset($presetArray, ['w' => 100]);

        $this->assertSame('small,large', $this->glideUrl->getParams()['p']);

        $this->assertSame(100, $this->glideUrl->getParams()['w']);
    }

    public function testPresetKeepsItsOwnPresetWhenTheParametersAlsoNameOne(): void
    {
        $this->glideUrl->preset('a', ['p' => 'b']);

        $this->assertSame('a', $this->glideUrl->getParams()['p']);
    }

    public function testPresetWithAnEmptyListWritesNoPreset(): void
    {
        $this->glideUrl->preset([]);

        $this->assertArrayNotHasKey('p', $this->glideUrl->getParams());
    }

    public function testPresetWithAnEmptyNameWritesNoPreset(): void
    {
        $this->glideUrl->preset('');

        $this->assertSame([], $this->glideUrl->getParams());
    }

    public function testPresetWithOnlyAnEmptyNameInTheListWritesNoPreset(): void
    {
        $this->glideUrl->preset(['']);

        $this->assertSame([], $this->glideUrl->getParams());
    }

    public function testPresetDropsAnEmptyNameFromTheList(): void
    {
        $this->glideUrl->preset(['a', '', 'b', '']);

        $this->assertSame(['p' => 'a,b'], $this->glideUrl->getParams());
    }

    public function testPresetWithAnEmptyNameStillWritesTheParameters(): void
    {
        $this->glideUrl->preset('', ['w' => 5]);

        $this->assertSame(['w' => 5], $this->glideUrl->getParams());
    }

    public function testPresetKeepsAPresetNamedZero(): void
    {
        $this->glideUrl->preset(['0', 'a']);

        $this->assertSame(['p' => '0,a'], $this->glideUrl->getParams());
    }

    public function testPresetSendsAStringAsOneNameCommasIncluded(): void
    {
        $this->glideUrl->preset('a,');

        $this->assertSame(['p' => 'a,'], $this->glideUrl->getParams());
    }

    public function testPresetWithNoNameLeavesAPresetGivenInTheParameters(): void
    {
        $this->glideUrl->preset('', ['p' => 'b']);

        $this->assertSame(['p' => 'b'], $this->glideUrl->getParams());
    }

    public function testPresetKeepsANameOfSpacesAndAStringHoldingCommas(): void
    {
        $this->glideUrl->preset([' ', 'a,']);

        $this->assertSame(['p' => ' ,a,'], $this->glideUrl->getParams());
    }

    public function testPresetReplacesParametersSetBefore(): void
    {
        $this->glideUrl->width(10)->preset('small', ['h' => 5]);

        $this->assertSame(['p' => 'small', 'h' => 5], $this->glideUrl->getParams());
    }

    public function testBuildMethodIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->build());
    }

    public function testBuildClearsParametersSetBefore(): void
    {
        $this->glideUrl->width(10)->build();

        $this->assertSame([], $this->glideUrl->getParams());
    }

    public function testCustomSendsOnlyTheParametersItWasGiven(): void
    {
        $url = $this->glideUrl->width(10)->custom(['h' => 5]);

        $this->assertSame(['h', 's'], array_keys($this->queryParams($url)));
    }

    public function testUrlSignsThePathTheClosureTransformed(): void
    {
        $url = $this->builderWithPathClosure()->width(10)->url();

        $this->assertSignedFor('/img/barfoo.png', $url);
    }

    public function testCustomSignsThePathTheClosureTransformed(): void
    {
        $url = $this->builderWithPathClosure()->custom(['w' => 10]);

        $this->assertSignedFor('/img/barfoo.png', $url);
    }

    public function testUrlBeforeAPathIsSetRaisesAnError(): void
    {
        $builder = new FluentUrlBuilder(UrlBuilderFactory::create('/img/', self::SIGNING_KEY));

        $this->expectException(Error::class);
        $builder->url();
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
        $this->assertSame($expectedPath, parse_url($customUrl, PHP_URL_PATH));
    }

    public function testUrlMethod(): void
    {
        $url = $this->glideUrl->width(40)->height(50)->fit('crop')->webp()->url();

        $this->assertStringContainsString('fm=webp', $url);
    }

    public function testBuiltParamsArrayIsInitialized(): void
    {
        $this->assertSame([], $this->glideUrl->getParams());
    }

    public function testPathClosure(): void
    {
        $this->glideUrl->setPathClosure(function (string $path): string {
            return 'bar' . $path;
        });

        $this->assertSame('barfoo.png', $this->glideUrl->getPath());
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

        $this->assertSame('/img/foo?s=7af3bd98ffed0ef0d402c2d33bd88b43', (string)$this->glideUrl);
    }

    public function testCloningAGlideUrl(): void
    {
        $foo = $this->glideUrl->setPath('foo')->width(45)->fit(Fit::Contain)->jpeg();
        $bar = $foo->clone()->png()->width(120);

        $this->assertNotSame($foo, $bar);

        $this->assertSame('png', $bar->getParams()['fm']);
        $this->assertSame(120, $bar->getParams()['w']);

        $this->assertSame('jpg', $foo->getParams()['fm']);
        $this->assertSame(45, $foo->getParams()['w']);
    }

    public function testTheBuilderCannotBeExtended(): void
    {
        $this->assertTrue((new ReflectionClass(FluentUrlBuilder::class))->isFinal());
    }

    #[TestWith(['setPath'])]
    #[TestWith(['setPathClosure'])]
    #[TestWith(['setUrlClosure'])]
    #[TestWith(['preset'])]
    #[TestWith(['build'])]
    #[TestWith(['clone'])]
    public function testFluentBuilderMethodsReturnStatic(string $method): void
    {
        $returnType = (new ReflectionMethod(FluentUrlBuilder::class, $method))->getReturnType();

        $this->assertInstanceOf(ReflectionNamedType::class, $returnType);
        $this->assertSame('static', $returnType->getName());
    }

    private function builderWithPathClosure(): FluentUrlBuilder
    {
        return (new FluentUrlBuilder(UrlBuilderFactory::create('/img/', self::SIGNING_KEY)))
            ->setPath('foo.png')
            ->setPathClosure(fn (string $path): string => 'bar' . $path);
    }

    /**
     * Validates the way a Glide server does, so a URL whose path and signature disagree fails here.
     */
    private function assertSignedFor(string $expectedPath, string $url): void
    {
        $path = parse_url($url, PHP_URL_PATH);
        $this->assertSame($expectedPath, $path);

        SignatureFactory::create(self::SIGNING_KEY)->validateRequest($path, $this->queryParams($url));
    }

    /**
     * @return array<string, mixed>
     */
    private function queryParams(string $url): array
    {
        $query = parse_url($url, PHP_URL_QUERY);
        $this->assertIsString($query);
        parse_str($query, $params);

        return array_combine(array_map(strval(...), array_keys($params)), $params);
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