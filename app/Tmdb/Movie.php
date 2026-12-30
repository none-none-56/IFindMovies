<?php

namespace App\Tmdb;

use Carbon\CarbonImmutable;

readonly class Movie
{
    /** @param  list<string>  $genres */
    public function __construct(
        public int $id,
        public string $title,
        public ?string $posterPath,
        public ?CarbonImmutable $releaseDate,
        public ?int $score,
        public array $genres,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, string>  $genres
     */
    public static function fromApi(array $data, array $genres): self
    {
        return new self(
            id: $data['id'],
            title: $data['title'],
            posterPath: $data['poster_path'] ?? null,
            releaseDate: self::date($data),
            score: self::score($data),
            genres: array_values(array_intersect_key($genres, array_flip($data['genre_ids'] ?? []))),
        );
    }

    /** @param  array<string, mixed>  $data */
    public static function date(array $data): ?CarbonImmutable
    {
        // TMDB sends an empty string when there is no release date yet
        return empty($data['release_date']) ? null : CarbonImmutable::parse($data['release_date']);
    }

    /** @param  array<string, mixed>  $data */
    public static function score(array $data): ?int
    {
        // No votes yet is not the same as a score of 0
        return empty($data['vote_count']) ? null : (int) round($data['vote_average'] * 10);
    }

    public function poster(string $size = 'w500'): ?string
    {
        return Image::url($this->posterPath, $size);
    }
}
