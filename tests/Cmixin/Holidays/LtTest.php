<?php

namespace Tests\Cmixin\Holidays;

use Cmixin\BusinessDay;
use PHPUnit\Framework\TestCase;

class LtTest extends TestCase
{
    const CARBON_CLASS = 'Carbon\Carbon';

    protected function setUp(): void
    {
        BusinessDay::enable(static::CARBON_CLASS);
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
    }

    public function testEasterMonday()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
        $carbon::setHolidaysRegion('lt-national');

        self::assertTrue($carbon::parse('2024-03-31')->isHoliday());
        self::assertTrue($carbon::parse('2024-04-01')->isHoliday());
        self::assertSame('easter-p1', $carbon::parse('2024-04-01')->getHolidayId());
        self::assertTrue($carbon::parse('2025-04-21')->isHoliday());
        self::assertTrue($carbon::parse('2026-04-06')->isHoliday());
        self::assertFalse($carbon::parse('2026-04-07')->isHoliday());
    }

    public function testAllSoulsDay()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
        $carbon::setHolidaysRegion('lt-national');

        // Public holiday since 2020
        self::assertFalse($carbon::parse('2018-11-02')->isHoliday());
        self::assertFalse($carbon::parse('2019-11-02')->isHoliday());
        self::assertTrue($carbon::parse('2020-11-02')->isHoliday());
        self::assertTrue($carbon::parse('2025-11-02')->isHoliday());
        self::assertSame('11-02', $carbon::parse('2025-11-02')->getHolidayId());
        self::assertTrue($carbon::parse('2025-11-01')->isHoliday());
    }
}
