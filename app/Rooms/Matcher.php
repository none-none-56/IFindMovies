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
     * @return array{movies: Collection<int, Title>, more: bool}
     */
    public function find(Collection $members, int $pages): array
    {
        $setups = $members
            ->map(fn (Member $member) => ['region' => $member->region, 'services' => $member->services])
            ->unique(fn (array $setup) => json_encode($setup))
            ->sortBy(fn (array $setup) => $this->tmdb->streamingOn($setup['region'], $setup['services'])['total'])
            ->values();

        $smallest = $setups->shift();

        if (! $smallest) {
            return ['movies' => collect(), 'more' => false];
        }

        $movies = collect();
        $available = 0;

        for ($page = 1; $page <= min($pages, self::MAX_PAGES); $page++) {
            $result = $this->tmdb->streamingOn($smallest['region'], $smallest['services'], $page);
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
}
