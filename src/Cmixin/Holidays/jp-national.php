<?php

/*
 * Act on National Holidays (国民の祝日に関する法律): a holiday that falls on a Sunday stays on that day and the
 * next day that is not a holiday is a day off too (article 3-2), a day between two holidays is a day off (article 3-3).
 * Official list: https://www8.cao.go.jp/chosei/shukujitsu/gaiyou.html
 */

// Days moved for the Tokyo Olympic Games.
$moved = static function (array $days, string $default): Closure {
    return static function ($year) use ($days, $default) {
        return $days[$year] ?? $default;
    };
};

return [
    '01-01-and-if-sunday-then-next-monday'                   => '01-01',
    'substitutes-01-01-if-sunday-then-next-monday'           => '= 01-02 on Monday',
    '2nd-monday-in-january'                                  => '= second Monday of January',
    '02-11-and-if-sunday-then-next-monday'                   => '02-11',
    'substitutes-02-11-if-sunday-then-next-monday'           => '= 02-12 on Monday',
    'emperor-s-birthday'                                     => '= 02-23 if year >= 2020',
    'substitutes-02-23-if-sunday-then-next-monday'           => '= 02-24 if year >= 2020 on Monday',
    'march-equinox-in-+09:00-and-if-sunday-then-next-monday' => '= March equinox of +09:00',
    'substitutes-march-equinox-if-sunday-then-next-monday'   => '= March equinox of +09:00 + 1 day on Monday',
    '04-29-and-if-sunday-then-next-monday'                   => '04-29',
    'substitutes-04-29-if-sunday-then-next-monday'           => '= 04-30 on Monday',
    // Accession of Emperor Naruhito: the days before and after are between two holidays.
    'day-before-accession-day'                               => '= 04-30 if year = 2019',
    'accession-day'                                          => '= 05-01 if year = 2019',
    'day-after-accession-day'                                => '= 05-02 if year = 2019',
    '05-03'                                                  => '05-03',
    '05-04-and-if-sunday-then-next-tuesday'                  => '05-04',
    '05-05-and-if-sunday-then-next-monday'                   => '05-05',
    'substitutes-05-03-if-sunday-then-next-wednesday'        => '= 05-06 if year >= 2007 on Wednesday',
    'substitutes-05-04-if-sunday-then-next-tuesday'          => '= 05-06 if year >= 2007 on Tuesday',
    'substitutes-05-05-if-sunday-then-next-monday'           => '= 05-06 on Monday',
    '3rd-monday-in-july'                                     => $moved([2020 => '07-23', 2021 => '07-22'], '= third Monday of July'),
    '08-11-and-if-sunday-then-next-monday'                   => $moved([2020 => '08-10', 2021 => '08-08'], '= 08-11 if year >= 2016'),
    'substitutes-08-11-if-sunday-then-next-monday'           => $moved([2021 => '08-09'], '= 08-12 if year >= 2016 on Monday'),
    '3rd-monday-in-september'                                => '= third Monday of September',
    '09-22-if-09-21-and-09-23-is-public-holiday'             => '= September equinox of +09:00 - 1 day if year >= 2003 on Tuesday',
    'september-equinox-in-+09:00'                            => '= September equinox of +09:00',
    'substitutes-09-23-if-sunday-then-next-monday'           => '= September equinox of +09:00 + 1 day on Monday',
    '2nd-monday-in-october'                                  => $moved([2020 => '07-24', 2021 => '07-23'], '= second Monday of October'),
    'enthronement-ceremony-day'                              => '= 10-22 if year = 2019',
    '11-03-and-if-sunday-then-next-monday'                   => '11-03',
    'substitutes-11-03-if-sunday-then-next-monday'           => '= 11-04 on Monday',
    '11-23-and-if-sunday-then-next-monday'                   => '11-23',
    'substitutes-11-23-if-sunday-then-next-monday'           => '= 11-24 on Monday',
    '12-23-and-if-sunday-then-next-monday'                   => '= 12-23 if year >= 1989 and year <= 2018',
    'substitutes-12-23-if-sunday-then-next-monday'           => '= 12-24 if year >= 1989 and year <= 2018 on Monday',
];
