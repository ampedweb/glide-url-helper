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
}
