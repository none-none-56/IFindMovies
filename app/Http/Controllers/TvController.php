<?php

namespace App\Http\Controllers;

use App\Tmdb\Client;
use Illuminate\Contracts\View\View;

class TvController extends Controller
{
    public function index(Client $tmdb): View
    {
        return view('index', [
            'heading' => 'TV shows',
            'sections' => [
                'Popular shows' => $tmdb->popular('tv'),
                'Top rated shows' => $tmdb->topRated('tv'),
            ],
        ]);
    }

    public function show(Client $tmdb, int $id): View
    {
        return view('show', ['title' => $tmdb->title('tv', $id) ?? abort(404)]);
    }
}
