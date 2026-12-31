<?php

namespace App\Http\Controllers;

use App\Tmdb\Client;
use Illuminate\Contracts\View\View;

class MoviesController extends Controller
{
    public function index(Client $tmdb): View
    {
        return view('index', [
            'heading' => 'Movies',
            'sections' => [
                'Popular movies' => $tmdb->popular('movie'),
                'Now playing' => $tmdb->nowPlaying(),
            ],
        ]);
    }

    public function show(Client $tmdb, int $id): View
    {
        return view('show', ['title' => $tmdb->title('movie', $id) ?? abort(404)]);
    }
}
