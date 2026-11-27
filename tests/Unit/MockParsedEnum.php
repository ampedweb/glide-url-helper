<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;

use AmpedWeb\GlideUrl\Concerns\ParsesValue;

enum MockParsedEnum: string
{
    use ParsesValue;

    case First = 'first';
    case Second = 'second';
}
