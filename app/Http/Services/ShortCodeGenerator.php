<?php

namespace App\Services;

use Illuminate\Support\Str;
use App\Models\Url;

class ShortCodeGenerator
{
    public function makeUnique(int $length = 6): string
    {
        do {
            $code = Str::lower(Str::random($length)); // a-z0-9
        } while (Url::where('code', $code)->exists());

        return $code;
    }
}
