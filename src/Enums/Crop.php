<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Enums;

use AmpedWeb\GlideUrl\Concerns\ParsesValue;

enum Crop: string
{
    use ParsesValue;

    /**
     * Select "top left" crop position
     * @see \AmpedWeb\GlideUrl\Can\HasCrop::cropToPosition()
     */
    case TopLeft = 'crop-top-left';

    /**
     * Select "top centre" crop position
     * @see \AmpedWeb\GlideUrl\Can\HasCrop::cropToPosition()
     */
    case Top = 'crop-top';

    /**
     * Select "top right" crop position
     * @see \AmpedWeb\GlideUrl\Can\HasCrop::cropToPosition()
     */
    case TopRight = 'crop-top-right';

    /**
     * Select "centre left" crop position
     * @see \AmpedWeb\GlideUrl\Can\HasCrop::cropToPosition()
     */
    case Left = 'crop-left';

    /**
     * Select "centre" crop position
     * @see \AmpedWeb\GlideUrl\Can\HasCrop::cropToPosition()
     */
    case Centre = 'crop-center';

    /**
     * Select "centre right" crop position
     * @see \AmpedWeb\GlideUrl\Can\HasCrop::cropToPosition()
     */
    case Right = 'crop-right';

    /**
     * Select "bottom left" crop position
     * @see \AmpedWeb\GlideUrl\Can\HasCrop::cropToPosition()
     */
    case BottomLeft = 'crop-bottom-left';

    /**
     * Select "bottom centre" crop position
     * @see \AmpedWeb\GlideUrl\Can\HasCrop::cropToPosition()
     */
    case Bottom = 'crop-bottom';

    /**
     * Select "bottom right" crop position
     * @see \AmpedWeb\GlideUrl\Can\HasCrop::cropToPosition()
     */
    case BottomRight = 'crop-bottom-right';
}
