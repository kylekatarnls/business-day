<?php

namespace Cmixin\BusinessDay\Util;

use Cmixin\BusinessDay;

/**
 * Memoizes the holidays (or extra workdays) of a region for a given year.
 *
 * Without it, each isHoliday() / isExtraWorkday() / isBusinessDay() call re-evaluates every definition
 * of the region for the year of the checked date (parsing strings, computing Easter, lunar dates, etc.),
 * so iterating over many days (addBusinessDays(), diffInBusinessDays()...) repeats the same work for
 * each day.
 *
 * Only plain string definitions are memoized (a closure may depend on anything). An entry is reused only
 * while the region definitions are strictly identical to the ones it was computed from, so any change
 * (setHolidays(), addHolidays(), resetHolidays(), a region loaded again...) invalidates it implicitly.
 */
class YearDaysCache
{
    /**
     * Max number of region/year/list entries kept, to bound the memory used when scanning many years.
     */
    public const MAX_ENTRIES = 1000;

    /**
     * @var array
     */
    private $entries = [];

    /**
     * Get the ID of the holiday (or extra workday) matching a day, as the full list of the year would give it.
     *
     * @param string|null $region      Current holidays region.
     * @param string      $list        Name of the getter ("getHolidays" or "getExtraWorkdays").
     * @param int         $year        Year of the checked day.
     * @param string      $date        Day and month of the checked day, as "d/m".
     * @param array       $definitions Current definitions of the region for this list.
     * @param callable    $crawl       Returns the full ordered list of [id, day] pairs of the year,
     *                                 where day is "d/m" or "d/m/Y".
     *
     * @return string|int|false|null The ID, false if the day is not in the list, or null when the
     *                               definitions cannot be memoized (caller must use the regular way).
     */
    public function find($region, string $list, int $year, string $date, array $definitions, callable $crawl)
    {
        $key = $region.'|'.$list.'|'.$year.'|'.date_default_timezone_get().'|'.
            (BusinessDay::shouldRaiseMissingCalendarExtensionException() ? 'raise' : 'skip');

        // "===" on arrays is immediate when both are the very same array (the usual case), else it compares them.
        if (!isset($this->entries[$key]) || $this->entries[$key]['definitions'] !== $definitions) {
            unset($this->entries[$key]);

            if (count($this->entries) >= static::MAX_ENTRIES) {
                array_shift($this->entries);
            }

            $this->entries[$key] = [
                'definitions' => $definitions,
                'days'        => $this->isMemoizable($definitions) ? $this->index($crawl()) : null,
            ];
        }

        $days = $this->entries[$key]['days'];

        if ($days === null) {
            return null;
        }

        $short = $days[$date] ?? null;
        $long = $days["$date/$year"] ?? null;

        if ($short === null && $long === null) {
            return false;
        }

        if ($short === null || ($long !== null && $long[0] < $short[0])) {
            return $long[1];
        }

        return $short[1];
    }

    private function isMemoizable(array $definitions): bool
    {
        foreach ($definitions as $definition) {
            if (is_callable($definition)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Index the days by "d/m" or "d/m/Y", keeping the first ID in order for each (and its position, so
     * a "d/m" holiday and a "d/m/Y" one on the same date resolve to the first defined, like a sequential scan).
     */
    private function index(array $pairs): array
    {
        $days = [];

        foreach ($pairs as $order => $pair) {
            [$id, $day] = $pair;

            if ($day && !isset($days[$day])) {
                $days[$day] = [$order, $id];
            }
        }

        return $days;
    }
}
