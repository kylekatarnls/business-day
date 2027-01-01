<?php

namespace Tests\Cmixin\Holidays;

use Cmixin\BusinessDay;
use PHPUnit\Framework\TestCase;

class HrTest extends TestCase
{
    const CARBON_CLASS = 'Carbon\Carbon';

    protected function setUp(): void
    {
        BusinessDay::enable(static::CARBON_CLASS);
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
    }

    public function testHolidaysChangedIn2020()
    {
        $carbon = static::CARBON_CLASS;

        foreach (['hr-national', 'hr-17', 'hr-19'] as $region) {
            $carbon::resetHolidays();
            $carbon::setHolidaysRegion($region);

            // Public holidays until 2019, working days since 2020
            foreach (['06-25', '10-08'] as $day) {
                self::assertTrue($carbon::parse("2019-$day")->isHoliday());
                self::assertFalse($carbon::parse("2020-$day")->isHoliday());
                self::assertFalse($carbon::parse("2027-$day")->isHoliday());
            }

            // Public holidays since 2020
            foreach (['05-30', '11-18'] as $day) {
                self::assertFalse($carbon::parse("2019-$day")->isHoliday());
                self::assertTrue($carbon::parse("2020-$day")->isHoliday());
                self::assertTrue($carbon::parse("2027-$day")->isHoliday());
            }
        }
    }

    public function testNames()
    {
        $carbon = static::CARBON_CLASS;
        $carbon::setHolidaysRegion('hr-national');

        self::assertSame('Statehood Day', $carbon::parse('2027-05-30')->getHolidayName('en'));
        self::assertSame('Dan državnosti', $carbon::parse('2027-05-30')->getHolidayName('hr'));
        self::assertSame(
            'Remembrance Day for the Victims of the Homeland War, Vukovar and Škabrnja',
            $carbon::parse('2027-11-18')->getHolidayName('en')
        );
        self::assertSame(
            'Dan sjećanja na žrtve Domovinskog rata i Dan sjećanja na žrtvu Vukovara i Škabrnje',
            $carbon::parse('2027-11-18')->getHolidayName('hr')
        );
    }
}
