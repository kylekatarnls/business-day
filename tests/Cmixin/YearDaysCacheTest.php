<?php

namespace Tests\Cmixin;

use Carbon\Carbon;
use Cmixin\BusinessDay;
use Cmixin\BusinessDay\Util\YearDaysCache;
use PHPUnit\Framework\TestCase;

class YearDaysCacheTest extends TestCase
{
    const CARBON_CLASS = 'Carbon\Carbon';

    protected function setUp(): void
    {
        BusinessDay::enable(static::CARBON_CLASS);
    }

    protected function tearDown(): void
    {
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
    }

    public function testResultsAreStableWhenRepeated()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('br-sp');

        for ($i = 0; $i < 3; $i++) {
            self::assertTrue($carbon::parse('2026-07-09')->isHoliday());
            self::assertSame('07-09', $carbon::parse('2026-07-09')->getHolidayId());
            self::assertFalse($carbon::parse('2026-07-10')->isHoliday());
            self::assertFalse($carbon::parse('2026-07-10')->getHolidayId());
            self::assertTrue($carbon::parse('2026-07-10')->isBusinessDay());
        }
    }

    /**
     * @dataProvider getRegions
     */
    public function testAllDaysOfAYearMatchGetYearHolidays($region)
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion($region);

        $expected = [];

        foreach ($carbon::getYearHolidays(2024) as $holiday) {
            $expected[$holiday->format('Y-m-d')] = true;
        }

        $date = $carbon::parse('2024-01-01');

        while ($date->year === 2024) {
            self::assertSame(
                isset($expected[$date->format('Y-m-d')]),
                $date->isHoliday(),
                $region.' '.$date->format('Y-m-d')
            );

            $date = $date->addDay();
        }
    }

    public static function getRegions(): array
    {
        return [['br-sp'], ['us-national'], ['fr-national'], ['de-by']];
    }

    public function testRegionsAreNotMixed()
    {
        $carbon = static::CARBON_CLASS;

        $carbon::setHolidaysRegion('br-sp');
        self::assertTrue($carbon::parse('2026-07-09')->isHoliday());

        $carbon::setHolidaysRegion('br-national');
        self::assertFalse($carbon::parse('2026-07-09')->isHoliday());

        $carbon::setHolidaysRegion('br-sp');
        self::assertTrue($carbon::parse('2026-07-09')->isHoliday());
    }

    public function testAddedHolidaysAreTakenIntoAccountAfterTheYearWasComputed()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('br-national');

        self::assertFalse($carbon::parse('2026-06-10')->isHoliday());

        $carbon::addHolidays('br-national', ['company-day' => '06-10']);

        self::assertTrue($carbon::parse('2026-06-10')->isHoliday());
        self::assertSame('company-day', $carbon::parse('2026-06-10')->getHolidayId());
        self::assertFalse($carbon::parse('2026-06-10')->isBusinessDay());
    }

    public function testReplacedHolidaysAreTakenIntoAccountAfterTheYearWasComputed()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('br-national');

        self::assertTrue($carbon::parse('2026-09-07')->isHoliday());

        $carbon::setHolidays('br-national', ['only-one' => '06-10']);

        self::assertFalse($carbon::parse('2026-09-07')->isHoliday());
        self::assertTrue($carbon::parse('2026-06-10')->isHoliday());

        $carbon::resetHolidays();
        $carbon::setHolidaysRegion('br-national');

        self::assertTrue($carbon::parse('2026-09-07')->isHoliday());
        self::assertFalse($carbon::parse('2026-06-10')->isHoliday());
    }

    public function testExtraWorkdaysAreTakenIntoAccountAfterTheYearWasComputed()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('br-national');

        // 2026-06-06 is a Saturday.
        self::assertFalse($carbon::parse('2026-06-06')->isExtraWorkday());
        self::assertFalse($carbon::parse('2026-06-06')->isBusinessDay());

        $carbon::addExtraWorkday('br-national', '06-06', 'compensation-day');

        self::assertTrue($carbon::parse('2026-06-06')->isExtraWorkday());
        self::assertSame('compensation-day', $carbon::parse('2026-06-06')->getExtraWorkdayId());
        self::assertTrue($carbon::parse('2026-06-06')->isBusinessDay());
    }

    public function testClosureHolidaysAreNeverMemoized()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('br-national');

        $day = '06-10';
        $carbon::addHolidays('br-national', [
            'dynamic' => function () use (&$day) {
                return $day;
            },
        ]);

        self::assertTrue($carbon::parse('2026-06-10')->isHoliday());
        self::assertFalse($carbon::parse('2026-06-11')->isHoliday());

        $day = '06-11';

        self::assertFalse($carbon::parse('2026-06-10')->isHoliday());
        self::assertTrue($carbon::parse('2026-06-11')->isHoliday());
    }

    public function testBusinessDaysArithmeticIsUnchanged()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('br-sp');

        self::assertSame('2026-07-10', $carbon::parse('2026-07-08')->addBusinessDays(1)->format('Y-m-d'));
        self::assertSame('2026-07-08', $carbon::parse('2026-07-10')->subBusinessDays(1)->format('Y-m-d'));
        self::assertSame('2026-07-20', $carbon::parse('2026-06-05')->addBusinessDays(30)->format('Y-m-d'));
    }

    public function testHolidaysOfASingleYear()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('br-national');
        $carbon::addHolidays('br-national', ['one-off' => '2026-06-10']);

        self::assertTrue($carbon::parse('2026-06-10')->isHoliday());
        self::assertSame('one-off', $carbon::parse('2026-06-10')->getHolidayId());
        self::assertFalse($carbon::parse('2027-06-10')->isHoliday());
        self::assertFalse($carbon::parse('2025-06-10')->isHoliday());
    }

    public function testFirstDefinedHolidayWinsWhenSeveralMatchTheSameDay()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidays('xx-first-yearly', [
            'yearly'  => '06-10',
            'one-off' => '2026-06-10',
        ]);
        $carbon::setHolidays('xx-first-one-off', [
            'one-off' => '2026-06-10',
            'yearly'  => '06-10',
        ]);

        $carbon::setHolidaysRegion('xx-first-yearly');
        self::assertSame('yearly', $carbon::parse('2026-06-10')->getHolidayId());
        self::assertSame('yearly', $carbon::parse('2027-06-10')->getHolidayId());

        $carbon::setHolidaysRegion('xx-first-one-off');
        self::assertSame('one-off', $carbon::parse('2026-06-10')->getHolidayId());
        self::assertSame('yearly', $carbon::parse('2027-06-10')->getHolidayId());
    }

    public function testCustomListGetterIsNotMemoized()
    {
        $carbon = static::CARBON_CLASS;
        $day = '06-10';
        $carbon::macro('getCustomHolidays', function () use (&$day) {
            return ['custom' => $day];
        });

        self::assertSame('custom', $carbon::parse('2026-06-10')->getDBDayId('getCustomHolidays'));

        $day = '06-11';

        self::assertFalse($carbon::parse('2026-06-10')->getDBDayId('getCustomHolidays'));
        self::assertSame('custom', $carbon::parse('2026-06-11')->getDBDayId('getCustomHolidays'));
    }

    public function testManyYearsAreStillComputedCorrectly()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('br-national');

        // More years than the cache keeps, then back to the first ones.
        for ($pass = 0; $pass < 2; $pass++) {
            for ($year = 2000; $year < 2000 + YearDaysCache::MAX_ENTRIES + 20; $year++) {
                self::assertTrue($carbon::parse("$year-09-07")->isHoliday(), "$year-09-07");
                self::assertFalse($carbon::parse("$year-09-08")->isHoliday(), "$year-09-08");
            }
        }
    }
}
