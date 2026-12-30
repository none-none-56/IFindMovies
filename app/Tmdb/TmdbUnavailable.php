<?php

namespace App\Tmdb;

use Illuminate\Http\Response;
use RuntimeException;

class TmdbUnavailable extends RuntimeException
{
    public function render(): Response
    {
        return response()->view('errors.503', [], 503);
    }
}
