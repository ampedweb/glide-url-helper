<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Enums;

use AmpedWeb\GlideUrl\Concerns\ParsesValue;

enum Rotate: string
{
    use ParsesValue;

    case Auto = 'auto';
    case R0 = '0';
    case R90 = '90';
    case R180 = '180';
    case R270 = '270';
}
