<?php

namespace App\Helpers;

class GeneralHelp
{
    public static function currency($value)
    {
        return number_format($value, 0, ',', '.');
    }

    public static function squence_invoice()
    {
    }
}
