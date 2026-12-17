<?php

return [
    'new-year'                => '01-01',
    // Saint Brigid's Day, a public holiday since 2023: the first Monday of February, or 1 February if it is a Friday
    'st-brigids-day'          => static function (int $year) {
        return $year >= 2023 ? '= 02-01 if Tuesday,Wednesday,Thursday,Saturday,Sunday then next Monday' : null;
    },
    '03-17'                   => '03-17',
    'easter-21'               => '= easter -21',
    'easter'                  => '= easter',
    'easter-p1'               => '= easter 1',
    '1st-monday-of-may'       => '= first Monday of May',
    '1st-monday-of-june'      => '= first Monday of June',
    '1st-monday-of-august'    => '= first Monday of August',
    '1st-monday-before-10-31' => '= last Monday of October',
    'christmas'               => '12-25',
    'christmas-next-day'      => '12-26',
    // Day of Remembrance and Recognition, a one-off public holiday
    '2022-03-18'              => '= 2022-03-18',
];
