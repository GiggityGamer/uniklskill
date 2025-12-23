<?php

namespace App\Helpers;

use Carbon\Carbon;

class DateHelper
{
    public static function timeAgo($timestamp)
    {
        return Carbon::parse($timestamp)->diffForHumans();
    }
}
