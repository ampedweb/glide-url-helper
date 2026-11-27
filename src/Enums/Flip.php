<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Enums;

use AmpedWeb\GlideUrl\Concerns\ParsesValue;

enum Flip: string
{
    use ParsesValue;

    case Both = 'both';
    case Horizontal = 'h';
    case Vertical = 'v';
}
