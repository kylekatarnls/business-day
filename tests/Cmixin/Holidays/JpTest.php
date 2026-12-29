<?php

namespace Tests\Cmixin\Holidays;

use Cmixin\BusinessDay;
use PHPUnit\Framework\TestCase;

class JpTest extends TestCase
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
        $carbon::resetHolidays();
        $carbon::setHolidaysRegion('jp-national');
        $carbon::addHolidays('jp-national', [
            'june-solstice' => '= June solstice of +09:00',
        ]);

        self::assertFalse($carbon::parse('2019-03-20')->isHoliday());
        self::assertTrue($carbon::parse('2019-03-21')->isHoliday());
        self::assertFalse($carbon::parse('2019-03-22')->isHoliday());

        self::assertFalse($carbon::parse('2019-06-21')->isHoliday());
        self::assertTrue($carbon::parse('2019-06-22')->isHoliday());
        self::assertFalse($carbon::parse('2019-06-23')->isHoliday());

        self::assertFalse($carbon::parse('2019-09-15')->isHoliday());
        self::assertTrue($carbon::parse('2019-09-16')->isHoliday());
        self::assertFalse($carbon::parse('2019-09-17')->isHoliday());

        self::assertFalse($carbon::parse('2019-09-22')->isHoliday());
        self::assertTrue($carbon::parse('2019-09-23')->isHoliday());
        self::assertFalse($carbon::parse('2019-09-24')->isHoliday());

        self::assertFalse($carbon::parse('2020-09-20')->isHoliday());
        self::assertTrue($carbon::parse('2020-09-21')->isHoliday());
        self::assertTrue($carbon::parse('2020-09-22')->isHoliday());
        self::assertFalse($carbon::parse('2020-09-23')->isHoliday());
        self::assertFalse($carbon::parse('2020-09-24')->isHoliday());
    }

    /**
     * @dataProvider getOfficialHolidays
     */
    public function testOfficialHolidays(int $year, array $expected)
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('jp-national');
        $holidays = array_map(static function ($holiday) {
            return $holiday->format('m-d');
        }, array_values($carbon::getYearHolidays($year)));
        sort($holidays);

        self::assertSame($expected, $holidays);
    }

    /**
     * @see https://www8.cao.go.jp/chosei/shukujitsu/syukujitsu.csv
     */
    public static function getOfficialHolidays(): array
    {
        return [
            2016 => [2016, [
                '01-01', '01-11', '02-11', '03-20', '03-21', '04-29', '05-03', '05-04', '05-05',
                '07-18', '08-11', '09-19', '09-22', '10-10', '11-03', '11-23', '12-23',
            ]],
            2017 => [2017, [
                '01-01', '01-02', '01-09', '02-11', '03-20', '04-29', '05-03', '05-04', '05-05',
                '07-17', '08-11', '09-18', '09-23', '10-09', '11-03', '11-23', '12-23',
            ]],
            2018 => [2018, [
                '01-01', '01-08', '02-11', '02-12', '03-21', '04-29', '04-30', '05-03', '05-04',
                '05-05', '07-16', '08-11', '09-17', '09-23', '09-24', '10-08', '11-03', '11-23',
                '12-23', '12-24',
            ]],
            2019 => [2019, [
                '01-01', '01-14', '02-11', '03-21', '04-29', '04-30', '05-01', '05-02', '05-03',
                '05-04', '05-05', '05-06', '07-15', '08-11', '08-12', '09-16', '09-23', '10-14',
                '10-22', '11-03', '11-04', '11-23',
            ]],
            2020 => [2020, [
                '01-01', '01-13', '02-11', '02-23', '02-24', '03-20', '04-29', '05-03', '05-04',
                '05-05', '05-06', '07-23', '07-24', '08-10', '09-21', '09-22', '11-03', '11-23',
            ]],
            2021 => [2021, [
                '01-01', '01-11', '02-11', '02-23', '03-20', '04-29', '05-03', '05-04', '05-05',
                '07-22', '07-23', '08-08', '08-09', '09-20', '09-23', '11-03', '11-23',
            ]],
            2022 => [2022, [
                '01-01', '01-10', '02-11', '02-23', '03-21', '04-29', '05-03', '05-04', '05-05',
                '07-18', '08-11', '09-19', '09-23', '10-10', '11-03', '11-23',
            ]],
            2023 => [2023, [
                '01-01', '01-02', '01-09', '02-11', '02-23', '03-21', '04-29', '05-03', '05-04',
                '05-05', '07-17', '08-11', '09-18', '09-23', '10-09', '11-03', '11-23',
            ]],
            2024 => [2024, [
                '01-01', '01-08', '02-11', '02-12', '02-23', '03-20', '04-29', '05-03', '05-04',
                '05-05', '05-06', '07-15', '08-11', '08-12', '09-16', '09-22', '09-23', '10-14',
                '11-03', '11-04', '11-23',
            ]],
            2025 => [2025, [
                '01-01', '01-13', '02-11', '02-23', '02-24', '03-20', '04-29', '05-03', '05-04',
                '05-05', '05-06', '07-21', '08-11', '09-15', '09-23', '10-13', '11-03', '11-23',
                '11-24',
            ]],
            2026 => [2026, [
                '01-01', '01-12', '02-11', '02-23', '03-20', '04-29', '05-03', '05-04', '05-05',
                '05-06', '07-20', '08-11', '09-21', '09-22', '09-23', '10-12', '11-03', '11-23',
            ]],
            2027 => [2027, [
                '01-01', '01-11', '02-11', '02-23', '03-21', '03-22', '04-29', '05-03', '05-04',
                '05-05', '07-19', '08-11', '09-20', '09-23', '10-11', '11-03', '11-23',
            ]],
        ];
    }

    /**
     * @dataProvider getHolidayNames
     */
    public function testHolidayNames(string $date, string $english, string $japanese)
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('jp-national');

        self::assertSame($english, $carbon::parse($date)->getHolidayName('en'));
        self::assertSame($japanese, $carbon::parse($date)->getHolidayName('jp'));
    }

    public static function getHolidayNames(): array
    {
        return [
            'New Year'                       => ['2026-01-01', 'New Year', '元日'],
            'Constitution Day'               => ['2026-05-03', 'Constitution Day', '憲法記念日'],
            'Emperor\'s Birthday until 2018' => ['2018-12-23', 'Emperor\'s Birthday', '天皇誕生日'],
            'Emperor\'s Birthday from 2020'  => ['2025-02-23', 'Emperor\'s Birthday', '天皇誕生日'],
            'Substitute holiday'             => ['2025-02-24', 'Public Holiday', '振替休日'],
            'Marine Day'                     => ['2026-07-20', 'Marine Day', '海の日'],
            'Marine Day moved in 2021'       => ['2021-07-22', 'Marine Day', '海の日'],
            'Accession Day'                  => ['2019-05-01', 'Accession Day', '天皇の即位の日'],
        ];
    }

    /**
     * The day between two holidays is a holiday too, it is 22 September in 2026 and 21 September in 2032.
     */
    public function testDayBetweenRespectForTheAgedDayAndAutumnalEquinox()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('jp-national');

        self::assertTrue($carbon::parse('2026-09-22')->isHoliday());
        self::assertTrue($carbon::parse('2032-09-20')->isHoliday());
        self::assertTrue($carbon::parse('2032-09-21')->isHoliday());
        self::assertTrue($carbon::parse('2032-09-22')->isHoliday());
        self::assertFalse($carbon::parse('2032-09-23')->isHoliday());
        self::assertFalse($carbon::parse('2027-09-21')->isHoliday());
    }
}
