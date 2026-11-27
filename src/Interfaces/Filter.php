<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Interfaces;


interface Filter
{
    /** Apply a "greyscale" filter to the image */
    const string GREYSCALE = 'greyscale';

    /** Apply a "sepia" filter to the image */
    const string SEPIA = 'sepia';
}
