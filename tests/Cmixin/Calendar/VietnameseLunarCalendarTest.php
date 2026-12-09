<?php

namespace Tests\Cmixin\Calendar;

use Cmixin\BusinessDay\Calendar\LunarCalendar;
use Cmixin\BusinessDay\Calendar\VietnameseLunarCalendar;
use PHPUnit\Framework\TestCase;

class VietnameseLunarCalendarTest extends TestCase
{
    /** @dataProvider getDates */
    public function testDatesAtVietnameseTime(string $lunar, string $gregorian): void
    {
        self::assertSame($gregorian, implode('-', (new VietnameseLunarCalendar($lunar))->toGregorian()));
        self::assertSame($gregorian, implode('-', VietnameseLunarCalendar::convertLunarToGregorian($lunar)));
    }

    public static function getDates(): array
    {
        $tests = [
            ['1968-01-01', '1968-1-29'], // first year of the table, 1968-1-30 in China
            ['1969-01-01', '1969-2-16'], // 1969-2-17 in China
            ['1985-01-01', '1985-1-21'], // 1985-2-20 in China
            ['1985-L2-1', '1985-3-21'], // leap 2nd month in Vietnam, leap 10th month of 1984 in China
            ['1987-L7-1', '1987-8-24'], // leap 7th month in Vietnam, leap 6th month in China
            ['2007-01-01', '2007-2-17'], // 2007-2-18 in China
            ['2009-3-10', '2009-4-4'], // 2009-4-5 in China
            ['2025-01-01', '2025-1-29'], // same day in both calendars
            ['2030-01-01', '2030-2-2'], // 2030-2-3 in China
            ['2031-L3-1', '2031-4-21'], // new moon at 23:57, Vietnamese time, 2031-4-22 in China
            ['2050-12-29', '2051-2-10'], // last day of the table
        ];

        return array_combine(array_column($tests, 0), $tests);
    }

    public function testChineseCalendarKeepsItsOwnDates(): void
    {
        self::assertSame('2007-2-18', implode('-', (new LunarCalendar('2007-01-01'))->toGregorian()));
        self::assertSame('2030-2-3', implode('-', (new LunarCalendar('2030-01-01'))->toGregorian()));
        self::assertSame('2030-2-3', implode('-', LunarCalendar::convertLunarToGregorian('2030-01-01')));
    }

    public function testYearsOutsideTheTableFallBackToTheChineseCalendar(): void
    {
        foreach (['1965-01-01', '2051-01-01'] as $lunar) {
            self::assertSame(
                (new LunarCalendar($lunar))->toGregorian(),
                (new VietnameseLunarCalendar($lunar))->toGregorian()
            );
        }

        // Before 1968, Vietnam used the Chinese calendar, so not 1965-2-1 like UTC+7 would give.
        self::assertSame('1965-2-2', implode('-', (new VietnameseLunarCalendar('1965-01-01'))->toGregorian()));
    }
}
