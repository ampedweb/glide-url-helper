<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Interfaces;


interface Border
{
    /** Place border on top of image (default). */
    const string OVERLAY = 'overlay';

    /** Shrink image within border (canvas does not change). */
    const string SHRINK = 'shrink';

    /** Expands canvas to accommodate border. */
    const string EXPAND = 'expand';
}
