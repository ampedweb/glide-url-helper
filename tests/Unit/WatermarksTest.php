<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Exceptions\InvalidMarkFitException;
use AmpedWeb\GlideUrl\Exceptions\InvalidMarkPositionException;
use AmpedWeb\GlideUrl\Enums\Fit;
use AmpedWeb\GlideUrl\Enums\Position;
use AmpedWeb\GlideUrl\Tests\TestCase;

class WatermarksTest extends TestCase
{


    public function testMarkIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->mark('foo.png'));
    }

    public function testMarkWidthIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->markWidth(45));
    }

    public function testMarkHeightIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->markHeight(50));
    }

    public function testMarkFitIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->markFit());
    }

    public function testMarkXIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->markX(45));
    }

    public function testMarkYIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->markY(45));
    }

    public function testMarkPadIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->markPad(5));
    }

    public function testMarkPosIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->markPos());
    }

    public function testMarkAlphaIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->markAlpha());
    }

    public function testMarkSetsCorrectValue(): void
    {
        $this->glideUrl->mark('foo.png');
        $this->assertEquals('foo.png', $this->glideUrl->getParams()['mark']);
    }

    public function testMarkWidthSetsCorrectValue(): void
    {
        $this->glideUrl->markWidth(10);
        $this->assertEquals(10, $this->glideUrl->getParams()['markw']);

        $this->glideUrl->markWidth('5w');
        $this->assertEquals('5w', $this->glideUrl->getParams()['markw']);
    }

    public function testMarkHeightSetsCorrectValue(): void
    {
        $this->glideUrl->markHeight(29);
        $this->assertEquals('29', $this->glideUrl->getParams()['markh']);

        $this->glideUrl->markHeight('70h');
        $this->assertEquals('70h', $this->glideUrl->getParams()['markh']);
    }

    public function testMarkFitSetsCorrectValue(): void
    {
        foreach (['contain', 'max','fill-max', 'fill', 'stretch', 'crop'] as $fit) {
            $this->glideUrl->markFit($fit);
            $this->assertEquals($fit, $this->glideUrl->getParams()['markfit']);
        }
    }

    public function testMarkFitStoresTheStringValueOfACase(): void
    {
        $this->glideUrl->markFit(Fit::Stretch);
        $this->assertSame('stretch', $this->glideUrl->getParams()['markfit']);
    }

    public function testMarkFitDefaultsToContain(): void
    {
        $this->glideUrl->markFit();
        $this->assertSame('contain', $this->glideUrl->getParams()['markfit']);
    }

    public function testMarkFitThrowsExceptionIfInvalidParameterIsPassed(): void
    {
        $this->expectException(InvalidMarkFitException::class);

        $this->glideUrl->markFit('foo');
    }

    public function testMarkXSetsCorrectValue(): void
    {
        $this->glideUrl->markX(5);
        $this->assertEquals(5, $this->glideUrl->getParams()['markx']);
    }

    public function testMarkYSetsCorrectValue(): void
    {
        $this->glideUrl->markY(9);
        $this->assertEquals(9, $this->glideUrl->getParams()['marky']);
    }

    public function testMarkPadSetsCorrectValue(): void
    {
        $this->glideUrl->markPad(5);
        $this->assertEquals(5, $this->glideUrl->getParams()['markpad']);
    }

    public function testMarkPosSetsCorrectValue(): void
    {
        foreach ([
                     'top-left',
                     'top',
                     'top-right',
                     'left',
                     'center',
                     'right',
                     'bottom-left',
                     'bottom',
                     'bottom-right'
                 ] as $position) {
            $this->glideUrl->markPos($position);
            $this->assertEquals($position, $this->glideUrl->getParams()['markpos']);
        }
    }

    public function testPositionParsesItsGlideValueIntoTheCase(): void
    {
        $this->assertSame(Position::Centre, Position::tryParse('center'));
    }

    public function testMarkPosStoresTheStringValueOfACase(): void
    {
        $this->glideUrl->markPos(Position::TopLeft);
        $this->assertSame('top-left', $this->glideUrl->getParams()['markpos']);
    }

    public function testMarkPosDefaultsToCentre(): void
    {
        $this->glideUrl->markPos();
        $this->assertSame('center', $this->glideUrl->getParams()['markpos']);
    }

    public function testMarkPosThrowsExceptionIfInvalidParameterIsPassed(): void
    {
        $this->expectException(InvalidMarkPositionException::class);

        $this->glideUrl->markPos('foo');
    }

    public function testMarkAlphaSetsCorrectValue(): void
    {
        $this->glideUrl->markAlpha(45);
        $this->assertEquals(45, $this->glideUrl->getParams()['markalpha']);
    }

    public function testMarkAlphaClampsValue(): void
    {
        $this->glideUrl->markAlpha(-54);
        $this->assertEquals(0, $this->glideUrl->getParams()['markalpha']);

        $this->glideUrl->markAlpha(999);
        $this->assertEquals(100, $this->glideUrl->getParams()['markalpha']);
    }

    public function testMarkCanBeCleared(): void
    {
        $this->glideUrl->mark('foo')->mark();
        $this->assertArrayNotHasKey('mark', $this->glideUrl->getParams());
    }

    public function testMarkWidthCanBeCleared(): void
    {
        $this->glideUrl->markWidth(32)->markWidth();
        $this->assertArrayNotHasKey('markw', $this->glideUrl->getParams());
    }

    public function testMarkHeightCanBeCleared(): void
    {
        $this->glideUrl->markHeight(54)->markHeight();
        $this->assertArrayNotHasKey('markh', $this->glideUrl->getParams());
    }

    public function testMarkXCanBeCleared(): void
    {
        $this->glideUrl->markX(43)->markX();
        $this->assertArrayNotHasKey('markx', $this->glideUrl->getParams());
    }

    public function testMarkYCanBeCleared(): void
    {
        $this->glideUrl->markY(89)->markY();
        $this->assertArrayNotHasKey('marky', $this->glideUrl->getParams());
    }

    public function testMarkPadCanBeCleared(): void
    {
        $this->glideUrl->markPad('5w')->markPad();
        $this->assertArrayNotHasKey('markpad', $this->glideUrl->getParams());
    }
}