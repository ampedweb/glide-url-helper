<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Enums;

use AmpedWeb\GlideUrl\Concerns\ParsesValue;

enum Filter: string
{
    use ParsesValue;

    /** Apply a "greyscale" filter to the image */
    case Greyscale = 'greyscale';

    /** Apply a "sepia" filter to the image */
    case Sepia = 'sepia';
}
