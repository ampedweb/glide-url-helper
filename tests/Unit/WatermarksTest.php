<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Enums\Crop;
use AmpedWeb\GlideUrl\Enums\Fit;
use AmpedWeb\GlideUrl\Enums\Position;
use AmpedWeb\GlideUrl\Exceptions\InvalidDimensionException;
use AmpedWeb\GlideUrl\Exceptions\InvalidMarkFitException;
use AmpedWeb\GlideUrl\Exceptions\InvalidMarkPositionException;
use AmpedWeb\GlideUrl\FluentUrlBuilder;
use AmpedWeb\GlideUrl\Tests\Support\GlideServer;
use AmpedWeb\GlideUrl\Tests\TestCase;
use Closure;
use GdImage;
use League\Glide\Manipulators\Watermark;
use PHPUnit\Framework\Attributes\DataProvider;

class WatermarksTest extends TestCase
{
    private const int RED = 0xFF0000;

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
        $this->assertSame('foo.png', $this->glideUrl->getParams()['mark']);
    }

    public function testASecondMarkReplacesTheFirst(): void
    {
        $this->glideUrl->mark('first.png')->mark('second.png');
        $this->assertSame('second.png', $this->glideUrl->getParams()['mark']);
    }

    public function testMarkWidthSetsCorrectValue(): void
    {
        $this->glideUrl->markWidth(10);
        $this->assertSame(10, $this->glideUrl->getParams()['markw']);

        $this->glideUrl->markWidth('5w');
        $this->assertSame('5w', $this->glideUrl->getParams()['markw']);
    }

    public function testMarkHeightSetsCorrectValue(): void
    {
        $this->glideUrl->markHeight(29);
        $this->assertSame(29, $this->glideUrl->getParams()['markh']);

        $this->glideUrl->markHeight('70h');
        $this->assertSame('70h', $this->glideUrl->getParams()['markh']);
    }

    public function testMarkXSetsCorrectValue(): void
    {
        $this->glideUrl->markX(5);
        $this->assertSame(5, $this->glideUrl->getParams()['markx']);
    }

    public function testMarkYSetsCorrectValue(): void
    {
        $this->glideUrl->markY(9);
        $this->assertSame(9, $this->glideUrl->getParams()['marky']);
    }

    public function testMarkPadSetsCorrectValue(): void
    {
        $this->glideUrl->markPad(5);
        $this->assertSame(5, $this->glideUrl->getParams()['markpad']);
    }

    /**
     * @return iterable<string, array{Closure(FluentUrlBuilder, int|string): FluentUrlBuilder, string}>
     */
    public static function dimensionSetters(): iterable
    {
        yield 'markWidth' => [static fn (FluentUrlBuilder $url, int|string $d) => $url->markWidth($d), 'markw'];
        yield 'markHeight' => [static fn (FluentUrlBuilder $url, int|string $d) => $url->markHeight($d), 'markh'];
        yield 'markX' => [static fn (FluentUrlBuilder $url, int|string $d) => $url->markX($d), 'markx'];
        yield 'markY' => [static fn (FluentUrlBuilder $url, int|string $d) => $url->markY($d), 'marky'];
        yield 'markPad' => [static fn (FluentUrlBuilder $url, int|string $d) => $url->markPad($d), 'markpad'];
    }

    /**
     * @param Closure(FluentUrlBuilder, int|string): FluentUrlBuilder $setter
     */
    #[DataProvider('dimensionSetters')]
    public function testADimensionSetterRejectsANegativeDimension(Closure $setter, string $key): void
    {
        $this->expectException(InvalidDimensionException::class);
        $this->expectExceptionMessage('"-5" is not a Glide dimension');

        $setter($this->glideUrl, -5);
    }

    /**
     * @param Closure(FluentUrlBuilder, int|string): FluentUrlBuilder $setter
     */
    #[DataProvider('dimensionSetters')]
    public function testADimensionSetterDropsTheLeadingZerosOfARelativeDimension(Closure $setter, string $key): void
    {
        $setter($this->glideUrl, '007w');
        $this->assertSame('7w', $this->glideUrl->getParams()[$key]);
    }

    public function testMarkWidthRejectsAWord(): void
    {
        $this->expectException(InvalidDimensionException::class);
        $this->expectExceptionMessage('"nope" is not a Glide dimension');

        $this->glideUrl->markWidth('nope');
    }

    public function testMarkYRejectsAWord(): void
    {
        $this->expectException(InvalidDimensionException::class);
        $this->expectExceptionMessage('"nope" is not a Glide dimension');

        $this->glideUrl->markY('nope');
    }

    public function testARejectedDimensionLeavesTheBuilderAsItWas(): void
    {
        $this->glideUrl->markWidth(10);

        try {
            $this->glideUrl->markWidth(-5);
            $this->fail('markWidth(-5) did not throw.');
        } catch (InvalidDimensionException) {
            $this->assertSame(['markw' => 10], $this->glideUrl->getParams());
        }
    }

    /**
     * Every fit Glide's watermark manipulator accepts: the four plain fits and the nine crop positions, each as a
     * case and as its string value.
     *
     * @return iterable<string, array{Fit|Crop|string, string}>
     */
    public static function fitsGlideAllowsForAWatermark(): iterable
    {
        foreach ([Fit::Contain, Fit::Max, Fit::Stretch, Fit::Crop, ...Crop::cases()] as $case) {
            yield $case->name . ' case' => [$case, $case->value];
            yield $case->value . ' string' => [$case->value, $case->value];
        }
    }

    #[DataProvider('fitsGlideAllowsForAWatermark')]
    public function testMarkFitStoresAFitGlideAllowsForAWatermark(Fit|Crop|string $fit, string $expected): void
    {
        $this->glideUrl->markFit($fit);

        $this->assertSame($expected, $this->glideUrl->getParams()['markfit']);
        $this->assertSame($expected, (new Watermark())->setParams($this->glideUrl->getParams())->getFit());
    }

    /**
     * Glide's watermark manipulator drops these fits without an error, so the library rejects them.
     *
     * @return iterable<string, array{Fit|string, string}>
     */
    public static function fitsGlideIgnoresForAWatermark(): iterable
    {
        foreach ([Fit::Fill, Fit::FillMax, Fit::Cover] as $case) {
            yield $case->name . ' case' => [$case, $case->value];
            yield $case->value . ' string' => [$case->value, $case->value];
        }
        yield 'unknown string' => ['foo', 'foo'];
    }

    #[DataProvider('fitsGlideIgnoresForAWatermark')]
    public function testMarkFitRejectsAFitGlideIgnoresForAWatermark(Fit|string $fit, string $named): void
    {
        $this->expectException(InvalidMarkFitException::class);
        $this->expectExceptionMessage(sprintf('"%s" is not a Glide watermark fit', $named));

        $this->glideUrl->markFit($fit);
    }

    public function testMarkWithAnEmptyStringIsSentAsAnEmptyMark(): void
    {
        $this->glideUrl->mark('');

        $this->assertSame(['mark' => ''], $this->glideUrl->getParams());
    }

    public function testAnEmptyMarkSwitchesOffAWatermarkTheServerSetsByDefault(): void
    {
        $server = new GlideServer(['mark' => GlideServer::WATERMARK_PATH]);

        $this->assertWatermarkSpans($server->render($this->glideUrl->url()), 160, 80);

        $switchedOff = $server->render($this->glideUrl->mark('')->url());
        $this->assertNotRedAt($switchedOff, 160, 80);
        $this->assertNotRedAt($switchedOff, 199, 99);
    }

    public function testARejectedMarkPosLeavesTheBuilderAsItWas(): void
    {
        $this->glideUrl->markPos(Position::Top);

        try {
            $this->glideUrl->markPos('nowhere');
            $this->fail("markPos('nowhere') did not throw.");
        } catch (InvalidMarkPositionException) {
            $this->assertSame(['markpos' => 'top'], $this->glideUrl->getParams());
        }
    }

    public function testALaterMarkFitReplacesAnEarlierOne(): void
    {
        $this->glideUrl->markFit(Fit::Max)->markFit(Crop::TopLeft);

        $this->assertSame(['markfit' => 'crop-top-left'], $this->glideUrl->getParams());
    }

    public function testARejectedMarkFitLeavesTheBuilderAsItWas(): void
    {
        $this->glideUrl->markFit(Fit::Max);

        try {
            $this->glideUrl->markFit(Fit::Fill);
            $this->fail('markFit(Fit::Fill) did not throw.');
        } catch (InvalidMarkFitException) {
            $this->assertSame(['markfit' => 'max'], $this->glideUrl->getParams());
        }
    }

    public function testMarkPosSetsCorrectValue(): void
    {
        foreach (Position::cases() as $position) {
            $this->glideUrl->markPos($position->value);
            $this->assertSame($position->value, $this->glideUrl->getParams()['markpos']);
        }
    }

    public function testMarkPosStoresTheStringValueOfACase(): void
    {
        $this->glideUrl->markPos(Position::TopLeft);
        $this->assertSame('top-left', $this->glideUrl->getParams()['markpos']);
    }

    public function testMarkPosThrowsExceptionIfInvalidParameterIsPassed(): void
    {
        $this->expectException(InvalidMarkPositionException::class);
        $this->expectExceptionMessage(
            '"foo" is not a Glide watermark position: expected one of "top-left", "top", "top-right", "left", '
            . '"right", "center", "bottom-left", "bottom", "bottom-right".',
        );

        $this->glideUrl->markPos('foo');
    }

    public function testMarkAlphaSetsCorrectValue(): void
    {
        $this->glideUrl->markAlpha(45);
        $this->assertSame(45, $this->glideUrl->getParams()['markalpha']);
    }

    public function testMarkAlphaClampsValue(): void
    {
        $this->glideUrl->markAlpha(-54);
        $this->assertSame(0, $this->glideUrl->getParams()['markalpha']);

        $this->glideUrl->markAlpha(999);
        $this->assertSame(100, $this->glideUrl->getParams()['markalpha']);
    }

    public function testMarkCanBeCleared(): void
    {
        $this->glideUrl->mark('foo')->mark();
        $this->assertArrayNotHasKey('mark', $this->glideUrl->getParams());
    }

    /**
     * @param Closure(FluentUrlBuilder, int|string): FluentUrlBuilder $setter
     */
    #[DataProvider('dimensionSetters')]
    public function testADimensionSetterCanBeCleared(Closure $setter, string $key): void
    {
        $setter($this->glideUrl, 32);
        $this->assertArrayHasKey($key, $this->glideUrl->getParams());

        $this->glideUrl->markWidth()->markHeight()->markX()->markY()->markPad();
        $this->assertArrayNotHasKey($key, $this->glideUrl->getParams());
    }

    public function testMarkFitCanBeCleared(): void
    {
        $this->glideUrl->markFit(Fit::Max)->markFit();
        $this->assertArrayNotHasKey('markfit', $this->glideUrl->getParams());
    }

    public function testMarkPosCanBeCleared(): void
    {
        $this->glideUrl->markPos(Position::Center)->markPos();
        $this->assertArrayNotHasKey('markpos', $this->glideUrl->getParams());
    }

    public function testMarkAlphaCanBeCleared(): void
    {
        $this->glideUrl->markAlpha(50)->markAlpha();
        $this->assertArrayNotHasKey('markalpha', $this->glideUrl->getParams());
    }

    public function testAClearedMarkPosRendersTheWatermarkBottomRight(): void
    {
        $this->glideUrl->mark(GlideServer::WATERMARK_PATH)->markPos(Position::Center)->markPos();

        $this->assertWatermarkSpans($this->render(), 160, 80);
    }

    public function testACenteredWatermarkRendersInTheCenter(): void
    {
        $this->glideUrl->mark(GlideServer::WATERMARK_PATH)->markPos(Position::Center);

        $this->assertWatermarkSpans($this->render(), 80, 40);
    }

    public function testACenteredWatermarkIsMovedByMarkX(): void
    {
        $this->glideUrl->mark(GlideServer::WATERMARK_PATH)->markPos(Position::Center)->markX(50);

        $this->assertWatermarkSpans($this->render(), 130, 40);
    }

    public function testACenteredWatermarkIsMovedDownByMarkY(): void
    {
        $this->glideUrl->mark(GlideServer::WATERMARK_PATH)->markPos(Position::Center)->markY(20);

        $this->assertWatermarkSpans($this->render(), 80, 60);
    }

    public function testMarkPadOverridesMarkXAndMarkY(): void
    {
        $this->glideUrl->mark(GlideServer::WATERMARK_PATH)->markPos(Position::Center);
        $this->glideUrl->markX(50)->markY(20)->markPad(10);

        $this->assertWatermarkSpans($this->render(), 90, 50);
    }

    private function render(): GdImage
    {
        return new GlideServer()->render($this->glideUrl->url());
    }

    /**
     * The watermark is a 40x20 block of a red the source never contains, so its top-left corner places it.
     */
    private function assertWatermarkSpans(GdImage $image, int $left, int $top): void
    {
        $this->assertSame(self::RED, imagecolorat($image, $left, $top));
        $this->assertSame(self::RED, imagecolorat($image, $left + 39, $top + 19));
        $this->assertNotRedAt($image, $left - 1, $top);
        $this->assertNotRedAt($image, $left, $top - 1);
        $this->assertNotRedAt($image, $left + 40, $top + 19);
        $this->assertNotRedAt($image, $left + 39, $top + 20);
    }

    /**
     * A point past the image edge has no color to compare, and GD warns when asked for one.
     */
    private function assertNotRedAt(GdImage $image, int $x, int $y): void
    {
        if ($x >= imagesx($image) || $y >= imagesy($image)) {
            return;
        }

        $this->assertNotSame(self::RED, imagecolorat($image, $x, $y));
    }
}
