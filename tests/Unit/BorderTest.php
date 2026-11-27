<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;


use AmpedWeb\GlideUrl\Exceptions\InvalidBorderMethodException;
use AmpedWeb\GlideUrl\Enums\Border;
use AmpedWeb\GlideUrl\Tests\TestCase;

class BorderTest extends TestCase
{


    public function testBorderIsFluent(): void
    {
        $this->assertEquals($this->glideUrl, $this->glideUrl->border(1, 'gray', Border::Overlay));
    }

    public function testBorderThrowsInvalidBorderMethodExceptionWhenPassedAnInvalidMethodParameter(): void
    {
        $this->expectException(InvalidBorderMethodException::class);

        $this->glideUrl->border(1, 'green', 'foo');
    }

    public function testBorderSetsTheCorrectMethodValue(): void
    {
        $this->glideUrl->border(1, '000000', Border::Overlay);
        $this->assertEquals(
            sprintf('%s,%s,%s', 1, '000000', Border::Overlay->value),
            $this->glideUrl->getParams()['border']
        );
    }

    public function testBorderParsesItsGlideValueIntoTheCase(): void
    {
        $this->assertSame(Border::Expand, Border::tryParse('expand'));
    }

    public function testBorderStoresTheStringValueOfACase(): void
    {
        $this->glideUrl->border(1, '000000', Border::Expand);
        $this->assertSame('1,000000,expand', $this->glideUrl->getParams()['border']);
    }

    public function testBorderAcceptsTheGlideValueAsAString(): void
    {
        $this->glideUrl->border(1, '000000', 'expand');
        $this->assertSame('1,000000,expand', $this->glideUrl->getParams()['border']);
    }

    public function testBorderDefaultsToOverlay(): void
    {
        $this->glideUrl->border(1, '000000');
        $this->assertSame('1,000000,overlay', $this->glideUrl->getParams()['border']);
    }

    public function testBorderSetsTheCorrectWidthValue(): void
    {
        $this->glideUrl->border(5, '000000');
        $this->assertEquals(
            sprintf('%s,%s,%s', 5, '000000', Border::Overlay->value),
            $this->glideUrl->getParams()['border']
        );

        $this->glideUrl->border('8w', 'fff');
        $this->assertEquals(
            sprintf('%s,%s,%s', '8w', 'FFF', Border::Overlay->value),
            $this->glideUrl->getParams()['border']
        );
    }

    public function testBorderSetsTheCorrectColourValue(): void
    {
        $this->glideUrl->border(5, 'fff');
        $this->assertEquals(
            sprintf('%s,%s,%s', 5, 'FFF', Border::Overlay->value),
            $this->glideUrl->getParams()['border']
        );

        $this->glideUrl->border(8, 'afff');
        $this->assertEquals(
            sprintf('%s,%s,%s', 8, 'AFFF', Border::Overlay->value),
            $this->glideUrl->getParams()['border']
        );

        $this->glideUrl->border(12, 'abcdef');
        $this->assertEquals(
            sprintf('%s,%s,%s', 12, 'ABCDEF', Border::Overlay->value),
            $this->glideUrl->getParams()['border']
        );

        $this->glideUrl->border(20, '12abcdef');
        $this->assertEquals(
            sprintf('%s,%s,%s', 20, '12ABCDEF', Border::Overlay->value),
            $this->glideUrl->getParams()['border']
        );
    }
}