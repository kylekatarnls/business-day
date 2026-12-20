<?php

namespace Illuminate\Support\Facades;

use Carbon\CarbonInterface;

// Stand in for the optional Laravel facade during static analysis.
class Date
{
}

function isBusinessDay(): bool
{
    return Date::isBusinessDay();
}

function nextBusinessDay(): CarbonInterface
{
    return Date::nextBusinessDay();
}
