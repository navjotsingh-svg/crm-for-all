<?php

namespace App\Support;

use Illuminate\Support\Str;

class PasswordGenerator
{
    public static function make(int $length = 12): string
    {
        $length = max(10, min(24, $length));

        return Str::password($length, letters: true, numbers: true, symbols: false);
    }
}
