<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;


use AmpedWeb\GlideUrl\Can\HasColourParser;

class MockColourParser
{
    use HasColourParser {
        isDefaultColour as _isDefaultColour;
        isThreeDigitRgb as _isThreeDigitRgb;
        isFourDigitArgb as _isFourDigitArgb;
        isSixDigitRgb as _isSixDigitRgb;
        isEightDigitArgb as _isEightDigitArgb;
        parseColour as _parseColour;
    }

    public function isDefaultColour(string $colour): bool
    {
        return $this->_isDefaultColour($colour);
    }

    public function isThreeDigitRgb(string $colour): bool
    {
        return $this->_isThreeDigitRgb($colour);
    }

    public function isFourDigitArgb(string $colour): bool
    {
        return $this->_isFourDigitArgb($colour);
    }

    public function isSixDigitRgb(string $colour): bool
    {
        return $this->_isSixDigitRgb($colour);
    }

    public function isEightDigitArgb(string $colour): bool
    {
        return $this->_isEightDigitArgb($colour);
    }

    public function parseColour(string $colour): string
    {
        return $this->_parseColour($colour);
    }
}