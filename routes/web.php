<?php

use App\Http\Controllers\ActorsController;
use App\Http\Controllers\MoviesController;
use App\Http\Controllers\RoomsController;
use App\Http\Controllers\TvController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MoviesController::class, 'index'])->name('movies.index');
Route::get('/movies/{id}', [MoviesController::class, 'show'])->whereNumber('id')->name('movies.show');

Route::get('/tv', [TvController::class, 'index'])->name('tv.index');
Route::get('/tv/{id}', [TvController::class, 'show'])->whereNumber('id')->name('tv.show');

Route::get('/actors', [ActorsController::class, 'index'])->name('actors.index');
Route::get('/actors/{id}', [ActorsController::class, 'show'])->whereNumber('id')->name('actors.show');

Route::get('/rooms', [RoomsController::class, 'index'])->name('rooms.index');
Route::post('/rooms', [RoomsController::class, 'store'])->middleware('throttle:10,1')->name('rooms.store');
Route::get('/rooms/{room}', [RoomsController::class, 'show'])->name('rooms.show');
