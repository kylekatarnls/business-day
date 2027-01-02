<?php

namespace Tests\Cmixin\Holidays;

use Cmixin\BusinessDay;
use PHPUnit\Framework\TestCase;

class HuTest extends TestCase
{
    const CARBON_CLASS = 'Carbon\Carbon';

    protected function setUp(): void
    {
        BusinessDay::enable(static::CARBON_CLASS);
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
        $carbon::setHolidaysRegion('hu-national');
    }

    public function testGoodFriday()
    {
        $carbon = static::CARBON_CLASS;

        // Public holiday since 2017
        self::assertFalse($carbon::parse('2016-03-25')->isHoliday());
        self::assertTrue($carbon::parse('2017-04-14')->isHoliday());
        self::assertTrue($carbon::parse('2026-04-03')->isHoliday());
        self::assertTrue($carbon::parse('2027-03-26')->isHoliday());
        self::assertSame('easter-2', $carbon::parse('2027-03-26')->getHolidayId());
        self::assertSame('Nagypéntek', $carbon::parse('2027-03-26')->getHolidayName('hu'));
        self::assertFalse($carbon::parse('2027-03-27')->isHoliday());
    }
}
