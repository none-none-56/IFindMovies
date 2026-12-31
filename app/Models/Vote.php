<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $movie_id
 * @property bool $wants
 */
class Vote extends Model
{
    protected $fillable = ['movie_id', 'wants'];

    protected $casts = ['movie_id' => 'integer', 'wants' => 'boolean'];
}
