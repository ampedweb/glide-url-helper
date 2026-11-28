<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Tests\TestCase;

class ParsesValueTest extends TestCase
{
    public function testTryParseReturnsTheSameCaseWhenGivenACase(): void
    {
        $this->assertSame(MockParsedEnum::Second, MockParsedEnum::tryParse(MockParsedEnum::Second));
    }

    public function testTryParseReturnsTheCaseWhoseValueMatchesAString(): void
    {
        $this->assertSame(MockParsedEnum::Second, MockParsedEnum::tryParse('second'));
    }

    public function testTryParseReturnsNullForAStringMatchingNoCase(): void
    {
        $this->assertNull(MockParsedEnum::tryParse('third'));
    }

    public function testInvalidValueMessageNamesTheValueTheNounAndEveryAcceptedValue(): void
    {
        $this->assertSame(
            '"third" is not a Glide ordinal: expected one of "first", "second".',
            MockParsedEnum::invalidValueMessage('third', 'ordinal'),
        );
    }

    public function testInvalidValueMessageDescribesACaseByItsValue(): void
    {
        $this->assertSame(
            '"second" is not a Glide ordinal: expected one of "first", "second".',
            MockParsedEnum::invalidValueMessage(MockParsedEnum::Second, 'ordinal'),
        );
    }
}
