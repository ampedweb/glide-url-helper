<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Enums;

use AmpedWeb\GlideUrl\Concerns\ParsesValue;

enum Position: string
{
    use ParsesValue;

    case TopLeft = 'top-left';
    case Top = 'top';
    case TopRight = 'top-right';
    case Left = 'left';
    case Right = 'right';
    case Center = 'center';
    case BottomLeft = 'bottom-left';
    case Bottom = 'bottom';
    case BottomRight = 'bottom-right';
}
