<?php

namespace Tests\Cmixin\Holidays;

use Cmixin\BusinessDay;
use PHPUnit\Framework\TestCase;

class VnTest extends TestCase
{
    const CARBON_CLASS = 'Carbon\Carbon';

    protected function setUp(): void
    {
        BusinessDay::enable(static::CARBON_CLASS);
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
    }

    public function testHolidays()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('vn-national');

        self::assertFalse($carbon::parse('2025-01-27')->isHoliday());
        self::assertSame('1-day-before-vietnamese', $carbon::parse('2025-01-28')->getHolidayId());
        self::assertSame('vietnamese-1-0-1', $carbon::parse('2025-01-29')->getHolidayId());
        self::assertSame('vietnamese-1-0-1-p4', $carbon::parse('2025-02-02')->getHolidayId());
        self::assertFalse($carbon::parse('2025-02-03')->isHoliday());

        self::assertFalse($carbon::parse('2025-04-06')->isHoliday());
        self::assertSame('vietnamese-3-0-10', $carbon::parse('2025-04-07')->getHolidayId());
        self::assertFalse($carbon::parse('2025-04-08')->isHoliday());
    }

    /**
     * @dataProvider getLunarHolidays
     */
    public function testLunarHolidaysFollowTheVietnameseCalendar(string $date, string $holidayId, string $chineseDate)
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('vn-national');

        self::assertSame($holidayId, $carbon::parse($date)->getHolidayId());
        self::assertFalse($carbon::parse($chineseDate)->isHoliday());
    }

    public static function getLunarHolidays(): array
    {
        // Last column: a holiday when these lunar dates were read in the Chinese calendar, not one in Vietnam.
        return [
            'Vietnamese New Year 1968'                => ['1968-01-29', 'vietnamese-1-0-1', '1968-02-03'],
            'Vietnamese New Year 1985, a month early' => ['1985-01-21', 'vietnamese-1-0-1', '1985-02-20'],
            'Day before the Vietnamese New Year 2007' => ['2007-02-16', '1-day-before-vietnamese', '2007-02-22'],
            'Hung Kings Commemorations 2009'          => ['2009-04-04', 'vietnamese-3-0-10', '2009-04-05'],
            'Vietnamese New Year 2030'                => ['2030-02-02', 'vietnamese-1-0-1', '2030-02-07'],
            'Hung Kings Commemorations 2037'          => ['2037-04-24', 'vietnamese-3-0-10', '2037-04-25'],
            'Hung Kings Commemorations 2038'          => ['2038-04-13', 'vietnamese-3-0-10', '2038-04-14'],
        ];
    }
}
