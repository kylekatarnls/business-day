<?php

namespace Tests\Fixture;

/**
 * Day definition given as a callable string, returning a result that can change between calls.
 */
final class MovableDay
{
    /**
     * @var string
     */
    public static $day = '01-05';

    public static function get(int $year): string
    {
        return "$year-".self::$day;
    }
}
