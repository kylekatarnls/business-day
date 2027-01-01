<?php

namespace Tests\Cmixin\Holidays;

use Cmixin\BusinessDay;
use PHPUnit\Framework\TestCase;

class RoTest extends TestCase
{
    const CARBON_CLASS = 'Carbon\Carbon';

    protected function setUp(): void
    {
        BusinessDay::enable(static::CARBON_CLASS);
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
        $carbon::setHolidaysRegion('ro-national');
    }

    public function testDayAfterNewYear()
    {
        $carbon = static::CARBON_CLASS;

        self::assertTrue($carbon::parse('2023-01-02')->isHoliday());
        self::assertTrue($carbon::parse('2027-01-02')->isHoliday());
        self::assertSame('new-year-next-day', $carbon::parse('2027-01-02')->getHolidayId());
        self::assertSame('A doua zi de Anul Nou', $carbon::parse('2027-01-02')->getHolidayName('ro'));
        self::assertFalse($carbon::parse('2027-01-03')->isHoliday());
    }

    public function testEpiphanyAndSaintJohn()
    {
        $carbon = static::CARBON_CLASS;

        // Public holidays since 2024
        self::assertFalse($carbon::parse('2023-01-06')->isHoliday());
        self::assertFalse($carbon::parse('2023-01-07')->isHoliday());
        self::assertTrue($carbon::parse('2024-01-06')->isHoliday());
        self::assertTrue($carbon::parse('2024-01-07')->isHoliday());
        self::assertTrue($carbon::parse('2027-01-06')->isHoliday());
        self::assertSame('Boboteaza', $carbon::parse('2027-01-06')->getHolidayName('ro'));
        self::assertSame('Saint John the Baptist', $carbon::parse('2027-01-07')->getHolidayName('en'));
        self::assertSame('Sfântul Ioan Botezătorul', $carbon::parse('2027-01-07')->getHolidayName('ro'));
    }
}
