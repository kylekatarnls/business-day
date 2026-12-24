<?php

namespace Tests\Cmixin\Holidays;

use Cmixin\BusinessDay;
use PHPUnit\Framework\TestCase;

class ClTest extends TestCase
{
    const CARBON_CLASS = 'Carbon\Carbon';

    protected function setUp(): void
    {
        BusinessDay::enable(static::CARBON_CLASS);
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
        $carbon::setHolidaysRegion('cl-national');
    }

    public function testSaintPeterAndSaintPaul()
    {
        $this->assertHolidayDates('06-29', [
            '2026-06-29', // Monday
            '2027-06-28', // Tuesday, moved to the Monday of the same week
            '2022-06-27', // Wednesday, moved to the Monday of the same week
            '2023-06-26', // Thursday, moved to the Monday of the same week
            '2018-07-02', // Friday, moved to the next Monday
            '2024-06-29', // Saturday
            '2025-06-29', // Sunday
        ]);
    }

    public function testEncounterOfTwoWorlds()
    {
        $this->assertHolidayDates('10-12', [
            '2026-10-12', // Monday
            '2027-10-11', // Tuesday, moved to the Monday of the same week
            '2022-10-10', // Wednesday, moved to the Monday of the same week
            '2023-10-09', // Thursday, moved to the Monday of the same week
            '2018-10-15', // Friday, moved to the next Monday
            '2024-10-12', // Saturday
            '2025-10-12', // Sunday
        ]);
    }

    public function testEvangelicalChurchesDay()
    {
        $this->assertHolidayDates('10-31', [
            '2022-10-31', // Monday
            '2023-10-27', // Tuesday, moved to the previous Friday
            '2018-11-02', // Wednesday, moved to the Friday of the same week
            '2024-10-31', // Thursday
            '2025-10-31', // Friday
            '2026-10-31', // Saturday
            '2027-10-31', // Sunday
        ]);
    }

    private function assertHolidayDates(string $monthDay, array $dates): void
    {
        $carbon = static::CARBON_CLASS;

        foreach ($dates as $date) {
            self::assertSame($monthDay, $carbon::parse($date)->getHolidayId(), $date);

            $fixedDate = substr($date, 0, 5).$monthDay;

            self::assertSame($date === $fixedDate, $carbon::parse($fixedDate)->isHoliday(), $fixedDate);
        }
    }
}
