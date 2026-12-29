<?php

namespace Tests\Cmixin\Holidays;

use Cmixin\BusinessDay;
use PHPUnit\Framework\TestCase;

class ItTest extends TestCase
{
    const CARBON_CLASS = 'Carbon\Carbon';

    protected function setUp(): void
    {
        BusinessDay::enable(static::CARBON_CLASS);
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
    }

    public function testUnificationDay()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('it-national');

        // 2011 year
        self::assertTrue($carbon::parse('2011-03-17')->isHoliday());

        // other year
        self::assertFalse($carbon::parse('2012-03-17')->isHoliday());
    }

    public function testSaintFrancisDay()
    {
        $carbon = static::CARBON_CLASS;

        foreach (['it-national', 'it-32'] as $region) {
            $carbon::setHolidaysRegion($region);

            // National holiday since 2026 (law 151/2025)
            self::assertFalse($carbon::parse('2025-10-04')->isHoliday());
            self::assertTrue($carbon::parse('2026-10-04')->isHoliday());
            self::assertTrue($carbon::parse('2027-10-04')->isHoliday());
        }

        $holiday = $carbon::parse('2027-10-04');

        self::assertSame('San Francesco d\'Assisi', $holiday->getHolidayName('it'));
        self::assertSame('Saint Francis of Assisi', $holiday->getHolidayName('en'));
    }
}
