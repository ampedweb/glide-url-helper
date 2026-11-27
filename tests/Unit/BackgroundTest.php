<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Tests\Unit;




use AmpedWeb\GlideUrl\Tests\TestCase;

class BackgroundTest extends TestCase
{

    public function testBgIsFluent(): void
    {
        $this->assertSame($this->glideUrl, $this->glideUrl->bg('abc'));
    }

    public function testBgSetsCorrectValue(): void
    {
        $this->glideUrl->bg('def');
        $this->assertEquals('DEF', $this->glideUrl->getParams()['bg']);
    }

    public function testBackgroundSetsCorrectValue(): void
    {
        $this->glideUrl->background('0123CDEF');
        $this->assertEquals('0123CDEF', $this->glideUrl->getParams()['bg']);
    }
}