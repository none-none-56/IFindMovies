<?php

namespace App\Models;

use App\Rooms\Mood;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $code
 * @property CarbonImmutable $expires_at
 * @property ?Mood $mood
 * @property ?int $max_minutes
 * @property ?int $pick
 * @property int $pick_round
 */
class Room extends Model
{
    public const DAYS = 7;

    public const MAX_MEMBERS = 10;

    protected $fillable = ['code', 'expires_at', 'mood', 'max_minutes', 'pick', 'pick_round'];

    protected $attributes = ['pick_round' => 0];

    protected $casts = ['expires_at' => 'immutable_datetime', 'mood' => Mood::class];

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

    /** @param  array{name: string, region: string, services: list<int>}  $details */
    public function join(array $details): Member
    {
        $free = array_diff(range(0, self::MAX_MEMBERS - 1), $this->members()->pluck('color')->all());

        return $this->members()->create([...$details, 'color' => $free ? min($free) : 0]);
    }

    /** @return array<string, string> */
    public function filters(): array
    {
        return array_filter([
            'with_genres' => $this->mood?->genres(),
            'with_runtime.lte' => $this->max_minutes ? (string) $this->max_minutes : null,
            // Movies without a known length count as 0 minutes
            'with_runtime.gte' => $this->max_minutes ? '1' : null,
        ]);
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
