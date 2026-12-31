<?php

namespace App\Rooms;

use App\Models\Member;
use App\Tmdb\Client;
use App\Tmdb\Title;
use Illuminate\Support\Collection;

class Matcher
{
    public const MAX_PAGES = 10;

    public function __construct(private readonly Client $tmdb) {}

    /**
     * Movies that every member can stream, most popular first.
     *
     * A match has to be in everyone's catalogue, so it's enough to walk through the
     * smallest one and check each movie against the other members.
     *
     * @param  Collection<int, Member>  $members
     * @param  array<string, string>  $filters
     * @return array{movies: Collection<int, Title>, more: bool}
     */
    public function find(Collection $members, int $pages, array $filters = []): array
    {
        $setups = $members
            ->map(fn (Member $member) => ['region' => $member->region, 'services' => $member->services])
            ->unique(fn (array $setup) => json_encode($setup))
            ->sortBy(fn (array $setup) => $this->tmdb->streamingOn($setup['region'], $setup['services'], 1, $filters)['total'])
            ->values();

        $smallest = $setups->shift();

        if (! $smallest) {
            return ['movies' => collect(), 'more' => false];
        }

        $movies = collect();
        $available = 0;

        for ($page = 1; $page <= min($pages, self::MAX_PAGES); $page++) {
            $result = $this->tmdb->streamingOn($smallest['region'], $smallest['services'], $page, $filters);
            $available = $result['pages'];
            $movies = $movies->concat($result['movies']);

            if ($page >= $available) {
                break;
            }
        }

        $movies = $movies->unique('id');

        if ($setups->isNotEmpty()) {
            $services = $this->tmdb->streamingServices(array_values($movies->pluck('id')->all()));

            $movies = $movies->filter(fn (Title $movie) => $setups->every(
                fn (array $setup) => (bool) array_intersect($setup['services'], $services[$movie->id][$setup['region']] ?? []),
            ));
        }

        return ['movies' => $movies->values(), 'more' => $pages < min($available, self::MAX_PAGES)];
    }

    /**
     * Splits the most popular movies of two services into left only, both and right only.
     *
     * @param  array{region: string, service: int}  $left
     * @param  array{region: string, service: int}  $right
     * @return array{left: Collection<int, Title>, both: Collection<int, Title>, right: Collection<int, Title>}
     */
    public function compare(array $left, array $right): array
    {
        $movies = collect([1, 2])
            ->flatMap(fn (int $page) => [
                ...$this->tmdb->streamingOn($left['region'], [$left['service']], $page)['movies'],
                ...$this->tmdb->streamingOn($right['region'], [$right['service']], $page)['movies'],
            ])
            ->unique('id')
            ->values();
        $services = $this->tmdb->streamingServices(array_values($movies->pluck('id')->all()));
        $on = fn (array $side, Title $movie) => in_array($side['service'], $services[$movie->id][$side['region']] ?? [], true);

        return [
            'left' => $movies->filter(fn (Title $movie) => $on($left, $movie) && ! $on($right, $movie))->values(),
            'both' => $movies->filter(fn (Title $movie) => $on($left, $movie) && $on($right, $movie))->values(),
            'right' => $movies->filter(fn (Title $movie) => ! $on($left, $movie) && $on($right, $movie))->values(),
        ];
    }
}
