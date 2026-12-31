<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $region
 * @property list<int> $services
 * @property int $color
 */
class Member extends Model
{
    protected $fillable = ['name', 'region', 'services', 'color'];

    protected $casts = ['services' => 'array'];

    protected $attributes = ['color' => 0];

    /** @return HasMany<Vote, $this> */
    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }
}
