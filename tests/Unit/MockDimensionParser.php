<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;


use AmpedWeb\GlideUrl\Can\HasDimensionParser;

class MockDimensionParser
{
    use HasDimensionParser {
        dimensionIsRelative as _dimensionIsRelative;
        valueIsNumber as _valueIsNumber;
        parseDimension as _parseDimension;
    }

    public function dimensionIsRelative(string $dimension): bool
    {
        return $this->_dimensionIsRelative($dimension);
    }

    public function parseDimension(int|string $dimension): int|string
    {
        return $this->_parseDimension($dimension);
    }

    public function valueIsNumber(string $value): bool
    {
        return $this->_valueIsNumber($value);
    }
}