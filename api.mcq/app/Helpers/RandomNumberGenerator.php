<?php

namespace App\Helpers;

class RandomNumberGenerator
{
    public static function fourDigitRandomNumberGenerator()
    {
        return rand(1000, 9999);
    }
}
