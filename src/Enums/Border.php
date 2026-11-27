<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Enums;

use AmpedWeb\GlideUrl\Concerns\ParsesValue;

enum Border: string
{
    use ParsesValue;

    /** Place border on top of image (default). */
    case Overlay = 'overlay';

    /** Shrink image within border (canvas does not change). */
    case Shrink = 'shrink';

    /** Expands canvas to accommodate border. */
    case Expand = 'expand';
}
