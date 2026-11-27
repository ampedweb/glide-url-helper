<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Enums;

use AmpedWeb\GlideUrl\Concerns\ParsesValue;

enum Format: string
{
    use ParsesValue;

    case Avif = 'avif';
    case Gif = 'gif';
    case Heic = 'heic';
    case Jpeg = 'jpg';
    case ProgressiveJpeg = 'pjpg';
    case JpegXl = 'jxl';
    case Png = 'png';
    case Tiff = 'tiff';
    case Webp = 'webp';
}
