<?php

namespace App\Tmdb;

class Image
{
    public static function url(?string $path, string $size): ?string
    {
        return $path ? "https://image.tmdb.org/t/p/{$size}{$path}" : null;
    }
}
