<?php

namespace App\Http\Controllers;

use App\Tmdb\Client;
use Illuminate\Contracts\View\View;

class MoviesController extends Controller
{
    public function index(Client $tmdb): View
    {
        return view('index', [
            'popular' => $tmdb->popular(),
            'nowPlaying' => $tmdb->nowPlaying(),
        ]);
    }

    public function show(Client $tmdb, int $id): View
    {
        return view('show', [
            'movie' => $tmdb->movie($id) ?? abort(404),
        ]);
    }
}
