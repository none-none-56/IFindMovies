<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class RoomsController extends Controller
{
    public function store(): RedirectResponse
    {
        return to_route('rooms.show', Room::open());
    }

    public function show(Room $room): View
    {
        return view('rooms.show', ['room' => $room]);
    }
}
