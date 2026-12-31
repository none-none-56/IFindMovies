<?php

namespace App\Http\Controllers;

use App\Tmdb\Client;
use Illuminate\Contracts\View\View;

class ActorsController extends Controller
{
    public function index(Client $tmdb): View
    {
        return view('actors.index', ['people' => $tmdb->popularPeople()]);
    }

    public function show(Client $tmdb, int $id): View
    {
        return view('actors.show', ['person' => $tmdb->person($id) ?? abort(404)]);
    }
}
