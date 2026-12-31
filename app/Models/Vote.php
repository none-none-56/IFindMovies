<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** @property int $movie_id */
class Vote extends Model
{
    protected $fillable = ['movie_id'];

    protected $casts = ['movie_id' => 'integer'];
}
