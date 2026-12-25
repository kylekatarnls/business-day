<?php

namespace Tests\Cmixin\Holidays;

use Cmixin\BusinessDay;
use PHPUnit\Framework\TestCase;

class NzStlTest extends TestCase
{
    const CARBON_CLASS = 'Carbon\Carbon';

    protected function setUp(): void
    {
        BusinessDay::enable(static::CARBON_CLASS);
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
    }

    public function testSouthlandHasGoodFridayAndEasterTuesday()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('nz-stl');

        self::assertSame('Good Friday', $carbon::parse('2024-03-29')->getHolidayName());
        self::assertSame('Easter Tuesday', $carbon::parse('2024-04-02')->getHolidayName());
    }
}
