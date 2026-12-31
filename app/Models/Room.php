<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $code
 * @property CarbonImmutable $expires_at
 */
class Room extends Model
{
    public const DAYS = 7;

    public const MAX_MEMBERS = 10;

    protected $fillable = ['code', 'expires_at'];

    protected $casts = ['expires_at' => 'immutable_datetime'];

    public static function open(): self
    {
        // Expired rooms are cleaned up here so nobody has to set up a cron job
        self::query()->where('expires_at', '<', now())->delete();

        return self::create(['code' => Str::random(12), 'expires_at' => now()->addDays(self::DAYS)]);
    }

    /** @return HasMany<Member, $this> */
    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    /**
     * Expired rooms are gone, even if they haven't been deleted yet.
     *
     * @return Builder<Model>
     */
    public function resolveRouteBindingQuery($query, $value, $field = null): Builder
    {
        return parent::resolveRouteBindingQuery($query, $value, $field)->where('expires_at', '>', now());
    }
}
