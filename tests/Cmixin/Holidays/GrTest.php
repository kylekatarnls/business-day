<?php

namespace Tests\Cmixin\Holidays;

use Cmixin\BusinessDay;
use PHPUnit\Framework\TestCase;

class GrTest extends TestCase
{
    const CARBON_CLASS = 'Carbon\Carbon';

    protected function setUp(): void
    {
        BusinessDay::enable(static::CARBON_CLASS);
        $carbon = static::CARBON_CLASS;
        $carbon::resetHolidays();
        $carbon::setHolidaysRegion('gr-national');
    }

    public function testOrthodoxWhitMonday()
    {
        $carbon = static::CARBON_CLASS;

        foreach (['2024-06-24', '2025-06-09', '2026-06-01', '2027-06-21'] as $date) {
            $day = $carbon::parse($date);

            self::assertTrue($day->isHoliday(), $date);
            self::assertSame('orthodox-50', $day->getHolidayId(), $date);
            self::assertSame('Orthodox Whit Monday', $day->getHolidayName('en'), $date);
            self::assertSame('Αγίου Πνεύματος', $day->getHolidayName('el'), $date);
            self::assertFalse($day->addDay()->isHoliday(), $date);
        }
    }
}
