<?php

namespace Cmixin\BusinessDay\Calendar;

/**
 * The lunar calendar as it is kept in Vietnam.
 *
 * It follows the same rules as the Chinese one, but new moons and solar terms are taken at the Vietnamese
 * standard time (UTC+7) instead of the Chinese one (UTC+8). A new moon that falls between the two
 * midnights starts the month one day apart, and a leap month can land elsewhere in the year: the
 * Vietnamese New Year 2030 is February 2nd while the Chinese New Year is February 3rd, and 1985 has a
 * leap 2nd month in Vietnam while China has a leap 10th month in 1984, so the Vietnamese New Year 1985
 * is January 21st, a month before the Chinese one.
 *
 * North Vietnam moved its calendar from UTC+8 to UTC+7 in 1967 and the South followed in 1975, so the
 * years below start in 1968. They were computed for UTC+7 with the algorithm of Ho Ngoc Duc and end in
 * 2050, like KoreanLunarCalendar. The other years fall back to LunarCalendar.
 */
class VietnameseLunarCalendar extends LunarCalendar
{
    /**
     * Per lunar year: the month lengths (with the leap month), then the Gregorian date of the first day,
     * encoded as in LunarCalendar::$lunarMonthDays and LunarCalendar::$gregorianMatrix.
     *
     * @var array<int, int[]>
     */
    private static $years = [
        1968 => [0xFB54, 0xF603D],
        1969 => [0x1AD4, 0xF6250],
        1970 => [0x12DA, 0xF6446],
        1971 => [0xA95D, 0xF663B],
        1972 => [0x95A, 0xF684F],
        1973 => [0x149A, 0xF6A43],
        1974 => [0x9A4B, 0xF6C37],
        1975 => [0x164A, 0xF6E4B],
        1976 => [0x11AA5, 0xF703F],
        1977 => [0x16A8, 0xF7252],
        1978 => [0x16B4, 0xF7447],
        1979 => [0xCADA, 0xF763C],
        1980 => [0x12B6, 0xF7850],
        1981 => [0x936, 0xF7A45],
        1982 => [0x9497, 0xF7C39],
        1983 => [0x1496, 0xF7E4D],
        1984 => [0x154A, 0xF8042],
        1985 => [0x56A5, 0xF8235],
        1986 => [0xDA4, 0xF8449],
        1987 => [0xF5B4, 0xF863D],
        1988 => [0x156C, 0xF8851],
        1989 => [0x126E, 0xF8A46],
        1990 => [0xA92F, 0xF8C3B],
        1991 => [0x92E, 0xF8E4F],
        1992 => [0xC96, 0xF9044],
        1993 => [0x6D4A, 0xF9237],
        1994 => [0x1D4A, 0xF944A],
        1995 => [0x10D55, 0xF963F],
        1996 => [0xAD4, 0xF9853],
        1997 => [0x155A, 0xF9A47],
        1998 => [0xB26D, 0xF9C3C],
        1999 => [0x125C, 0xF9E50],
        2000 => [0x192C, 0xFA045],
        2001 => [0x9A95, 0xFA238],
        2002 => [0x1A94, 0xFA44C],
        2003 => [0x1B4A, 0xFA641],
        2004 => [0x4B55, 0xFA836],
        2005 => [0xAD4, 0xFAA49],
        2006 => [0xF4DA, 0xFAC3D],
        2007 => [0x14BA, 0xFAE51],
        2008 => [0x1256, 0xFB047],
        2009 => [0xB52B, 0xFB23A],
        2010 => [0x152A, 0xFB44E],
        2011 => [0x1694, 0xFB643],
        2012 => [0x96AA, 0xFB837],
        2013 => [0x15AA, 0xFBA4A],
        2014 => [0x12AB5, 0xFBC3F],
        2015 => [0x974, 0xFBE53],
        2016 => [0x14B6, 0xFC048],
        2017 => [0xCA57, 0xFC23C],
        2018 => [0xA4E, 0xFC450],
        2019 => [0xD26, 0xFC645],
        2020 => [0x8E93, 0xFC839],
        2021 => [0xD54, 0xFCA4C],
        2022 => [0x15AA, 0xFCC41],
        2023 => [0x49B5, 0xFCE36],
        2024 => [0x96C, 0xFD04A],
        2025 => [0xD4AE, 0xFD23D],
        2026 => [0x149C, 0xFD451],
        2027 => [0x1A4C, 0xFD646],
        2028 => [0xBD26, 0xFD83A],
        2029 => [0x1AA4, 0xFDA4D],
        2030 => [0x1B54, 0xFDC42],
        2031 => [0x6B6A, 0xFDE37],
        2032 => [0xADA, 0xFE04B],
        2033 => [0x1695D, 0xFE23F],
        2034 => [0x93A, 0xFE453],
        2035 => [0x149A, 0xFE648],
        2036 => [0xDA4B, 0xFE83C],
        2037 => [0x164A, 0xFEA4F],
        2038 => [0x16A4, 0xFEC44],
        2039 => [0xBB52, 0xFEE38],
        2040 => [0x16B4, 0xFF04C],
        2041 => [0xABA, 0xFF241],
        2042 => [0x495B, 0xFF436],
        2043 => [0x936, 0xFF64A],
        2044 => [0xF497, 0xFF83E],
        2045 => [0x1496, 0xFFA51],
        2046 => [0x154A, 0xFFC46],
        2047 => [0xB6A5, 0xFFE3A],
        2048 => [0xDA4, 0x10004E],
        2049 => [0x15AC, 0x100242],
        2050 => [0x6AB6, 0x100437],
    ];

    protected static function getYearData($lunarYear)
    {
        return self::$years[$lunarYear] ?? parent::getYearData($lunarYear);
    }
}
