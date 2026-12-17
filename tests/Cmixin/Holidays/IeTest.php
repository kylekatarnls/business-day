<?php

namespace Tests\Cmixin\Holidays;

use Cmixin\BusinessDay;
use PHPUnit\Framework\TestCase;

class IeTest extends TestCase
{
    const CARBON_CLASS = 'Carbon\Carbon';

    protected function setUp(): void
    {
        BusinessDay::enable(static::CARBON_CLASS);
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
    }

    public function testStBrigidsDay()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
        $carbon::setHolidaysRegion('ie-national');

        // Public holiday since 2023
        self::assertFalse($carbon::parse('2019-02-01')->isHoliday());
        self::assertFalse($carbon::parse('2022-02-07')->isHoliday());
        // First Monday of February
        self::assertTrue($carbon::parse('2023-02-06')->isHoliday());
        self::assertSame('st-brigids-day', $carbon::parse('2023-02-06')->getHolidayId());
        self::assertTrue($carbon::parse('2024-02-05')->isHoliday());
        self::assertTrue($carbon::parse('2025-02-03')->isHoliday());
        self::assertTrue($carbon::parse('2026-02-02')->isHoliday());
        self::assertTrue($carbon::parse('2027-02-01')->isHoliday());
        self::assertFalse($carbon::parse('2026-02-01')->isHoliday());
        // 1 February when it falls on a Friday
        self::assertTrue($carbon::parse('2030-02-01')->isHoliday());
        self::assertFalse($carbon::parse('2030-02-04')->isHoliday());
    }

    public function testOctoberBankHoliday()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
        $carbon::setHolidaysRegion('ie-national');

        // Last Monday of October, also when it is 31 October
        self::assertTrue($carbon::parse('2016-10-31')->isHoliday());
        self::assertFalse($carbon::parse('2016-10-24')->isHoliday());
        self::assertTrue($carbon::parse('2022-10-31')->isHoliday());
        self::assertFalse($carbon::parse('2022-10-24')->isHoliday());
        self::assertTrue($carbon::parse('2025-10-27')->isHoliday());
        self::assertSame('1st-monday-before-10-31', $carbon::parse('2025-10-27')->getHolidayId());
    }

    public function testDayOfRemembranceAndRecognition()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
        $carbon::setHolidaysRegion('ie-national');

        self::assertTrue($carbon::parse('2022-03-18')->isHoliday());
        self::assertSame('Day of Remembrance and Recognition', $carbon::parse('2022-03-18')->getHolidayName());
        self::assertFalse($carbon::parse('2023-03-18')->isHoliday());
    }
}
