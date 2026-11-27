<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;


use AmpedWeb\GlideUrl\Exceptions\InvalidDimensionException;
use AmpedWeb\GlideUrl\Tests\TestCase;

class DimensionParserTest extends TestCase
{
    protected MockDimensionParser $mock;

    protected function setUp(): void
    {
        parent::setUp();

        $this->mock = new MockDimensionParser();
    }

    public function testDimensionIsRelativeIdentifiesRelativeDimensions(): void
    {
        $this->assertTrue($this->mock->dimensionIsRelative('34w'));
        $this->assertTrue($this->mock->dimensionIsRelative('34h'));
        $this->assertFalse($this->mock->dimensionIsRelative('34'));
        $this->assertFalse($this->mock->dimensionIsRelative('abcd'));
    }

    public function testValueIsNumberIdentifiesNumbers(): void
    {
        $this->assertTrue($this->mock->valueIsNumber('32'));
        $this->assertTrue($this->mock->valueIsNumber('-34'));
        $this->assertTrue($this->mock->valueIsNumber('55'));
        $this->assertFalse($this->mock->valueIsNumber('5h'));
        $this->assertFalse($this->mock->valueIsNumber('32w'));
        $this->assertFalse($this->mock->valueIsNumber('abcd'));
    }

    public function testParseDimensionParsesRelativeDimensionsCorrectly(): void
    {
        $this->assertEquals('25w', $this->mock->parseDimension('25w'));
        $this->assertEquals('100w', $this->mock->parseDimension('4452w'));
        $this->assertEquals('15h', $this->mock->parseDimension('15h'));
        $this->assertEquals('0h', $this->mock->parseDimension('0h'));
        $this->assertEquals('100h', $this->mock->parseDimension('1000h'));
    }

    public function testParseDimensionParsesAbsoluteDimensionsCorrectly(): void
    {
        $this->assertEquals(450, $this->mock->parseDimension('450'));
        $this->assertEquals(0, $this->mock->parseDimension(0));
        $this->assertEquals(999999999, $this->mock->parseDimension(-999999999));
    }

    public function testParseDimensionClampsAbsoluteDimensionsBeyondTheIntegerRangeToTheMaximum(): void
    {
        $this->assertSame(PHP_INT_MAX, $this->mock->parseDimension('99999999999999999999'));
        $this->assertSame(PHP_INT_MAX, $this->mock->parseDimension('-9223372036854775808'));
    }

    public function testParseDimensionKeepsLeadingZerosAndLargeInRangeValuesExact(): void
    {
        $this->assertSame(7, $this->mock->parseDimension('007'));
        $this->assertSame(9007199254740993, $this->mock->parseDimension('9007199254740993'));
    }

    public function testParseDimensionThrowsExceptionIfDimensionIsInvalid(): void
    {
        $this->expectException(InvalidDimensionException::class);
        $this->mock->parseDimension('this is not a dimension');
    }
}