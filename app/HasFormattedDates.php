<?php

namespace App;

use Carbon\Carbon;

trait HasFormattedDates
{
    public function formatDate($value, $format = 'd-m-Y')
    {
        return $value ? Carbon::parse($value)->translatedFormat($format) : null;
    }
}
