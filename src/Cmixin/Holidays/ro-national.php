<?php

return [
    'new-year'           => '01-01',
    'new-year-next-day'  => '01-02',
    // Epiphany and Saint John the Baptist, public holidays since 2024
    '01-06'              => '= 01-06 if year >= 2024',
    'saint-john-baptist' => '= 01-07 if year >= 2024',
    '01-24'              => '01-24',
    '03-08'              => '03-08',
    'orthodox-2'         => '= orthodox -2',
    'orthodox-1'         => '= orthodox -1',
    'orthodox'           => '= orthodox',
    'orthodox-p1'        => '= orthodox 1',
    '05-01'              => '05-01',
    'orthodox-39'        => '= orthodox 39',
    'orthodox-49'        => '= orthodox 49',
    'orthodox-50'        => '= orthodox 50',
    '1st-sunday-of-may'  => '= first Sunday of May',
    '06-01'              => '06-01',
    '06-26'              => '06-26',
    '07-29'              => '07-29',
    '08-15'              => '08-15',
    '11-30'              => '11-30',
    '12-01'              => '12-01',
    '12-08'              => '12-08',
    'christmas'          => '12-25',
    'christmas-next-day' => '12-26',
];
