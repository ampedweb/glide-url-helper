<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Interfaces;


interface Crop
{
    /**
     * Select "top left" crop position
     * @see HasCrop::cropToPosition()
     */
    const string TOP_LEFT = 'crop-top-left';

    /**
     * Select "top centre" crop position
     * @see HasCrop::cropToPosition()
     */
    const string TOP = 'crop-top';

    /**
     * Select "top right" crop position
     * @see HasCrop::cropToPosition()
     */
    const string TOP_RIGHT = 'crop-top-right';

    /**
     * Select "centre left" crop position
     * @see HasCrop::cropToPosition()
     */
    const string LEFT = 'crop-left';

    /**
     * Select "centre" crop position
     * @see HasCrop::cropToPosition()
     */
    const string CENTER = 'crop-center';

    /**
     * Select "centre right" crop position
     * @see HasCrop::cropToPosition()
     */
    const string RIGHT = 'crop-right';

    /**
     * Select "bottom left" crop position
     * @see HasCrop::cropToPosition()
     */
    const string BOTTOM_LEFT = 'crop-bottom-left';

    /**
     * Select "bottom centre" crop position
     * @see HasCrop::cropToPosition()
     */
    const string BOTTOM = 'crop-bottom';

    /**
     * Select "bottom right" crop position
     * @see HasCrop::cropToPosition()
     */
    const string BOTTOM_RIGHT = 'crop-bottom-right';
}
