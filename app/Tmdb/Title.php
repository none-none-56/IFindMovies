<?php

namespace App\Tmdb;

use Carbon\CarbonImmutable;

readonly class Title
{
    /** @param  list<string>  $genres */
    public function __construct(
        public string $type,
        public int $id,
        public string $title,
        public ?string $posterPath,
        public ?CarbonImmutable $releaseDate,
        public ?int $score,
        public array $genres,
        public string $overview = '',
        public ?string $backdropPath = null,
    ) {}

    /**
     * TMDB describes movies and TV shows the same way but names some fields differently.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, string>  $genres
     */
    public static function fromApi(string $type, array $data, array $genres): self
    {
        return new self(
            type: $type,
            id: $data['id'],
            title: self::name($data),
            posterPath: $data['poster_path'] ?? null,
            releaseDate: self::date($data),
            score: self::score($data),
            genres: array_values(array_intersect_key($genres, array_flip($data['genre_ids'] ?? []))),
            overview: $data['overview'] ?? '',
            backdropPath: $data['backdrop_path'] ?? null,
        );
    }

    /** @param  array<string, mixed>  $data */
    public static function name(array $data): string
    {
        return $data['title'] ?? $data['name'] ?? 'Untitled';
    }

    /** @param  array<string, mixed>  $data */
    public static function date(array $data): ?CarbonImmutable
    {
        // TMDB sends an empty string when there is no release date yet
        $date = ($data['release_date'] ?? '') ?: ($data['first_air_date'] ?? '');

        return $date ? CarbonImmutable::parse($date) : null;
    }

    /** @param  array<string, mixed>  $data */
    public static function score(array $data): ?int
    {
        // No votes yet is not the same as a score of 0
        return empty($data['vote_count']) ? null : (int) round($data['vote_average'] * 10);
    }

    public function url(): string
    {
        return route($this->type === 'tv' ? 'tv.show' : 'movies.show', $this->id);
    }

    public function backdrop(string $size = 'w1280'): ?string
    {
        return Image::url($this->backdropPath, $size);
    }

    public function poster(string $size = 'w500'): ?string
    {
        return Image::url($this->posterPath, $size);
    }
}
