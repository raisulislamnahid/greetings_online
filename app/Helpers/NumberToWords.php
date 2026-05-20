<?php

namespace App\Helpers;

use NumberFormatter;

class NumberToWords
{
    public static function convert($number)
    {
        $formatter = new NumberFormatter("en", NumberFormatter::SPELLOUT);
        return ucwords($formatter->format($number));
    }
}
