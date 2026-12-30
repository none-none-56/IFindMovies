<?php

namespace App\Tmdb;

use Carbon\CarbonImmutable;

readonly class MovieDetails
{
    /**
     * @param  list<string>  $genres
     * @param  list<array{name: string, job: string}>  $crew
     * @param  list<array{name: string, character: string, photo: ?string}>  $cast
     * @param  list<array{thumb: string, full: string}>  $images
     */
    public function __construct(
        public int $id,
        public string $title,
        public string $overview,
        public ?string $poster,
        public ?CarbonImmutable $releaseDate,
        public ?int $runtime,
        public ?int $score,
        public array $genres,
        public array $crew,
        public array $cast,
        public array $images,
        public ?string $trailer,
    ) {}

    /** @param  array<string, mixed>  $data */
    public static function fromApi(array $data): self
    {
        return new self(
            id: $data['id'],
            title: $data['title'],
            overview: $data['overview'] ?? '',
            poster: Image::url($data['poster_path'] ?? null, 'w500'),
            releaseDate: Movie::date($data),
            runtime: ($data['runtime'] ?? 0) ?: null,
            score: Movie::score($data),
            genres: array_column($data['genres'] ?? [], 'name'),
            crew: self::crew($data['credits']['crew'] ?? []),
            cast: self::cast($data['credits']['cast'] ?? []),
            images: self::images($data['images']['backdrops'] ?? []),
            trailer: self::trailer($data['videos']['results'] ?? []),
        );
    }

    /**
     * @param  list<array<string, mixed>>  $cast
     * @return list<array{name: string, character: string, photo: ?string}>
     */
    private static function cast(array $cast): array
    {
        return array_map(fn (array $person) => [
            'name' => $person['name'],
            'character' => $person['character'] ?? '',
            'photo' => Image::url($person['profile_path'] ?? null, 'w342'),
        ], array_slice($cast, 0, 10));
    }

    /**
     * @param  list<array<string, mixed>>  $images
     * @return list<array{thumb: string, full: string}>
     */
    private static function images(array $images): array
    {
        return array_map(fn (array $image) => [
            'thumb' => (string) Image::url($image['file_path'], 'w780'),
            'full' => (string) Image::url($image['file_path'], 'w1280'),
        ], array_slice($images, 0, 9));
    }

    /**
     * The people who directed or wrote it, one entry per person.
     *
     * @param  list<array<string, mixed>>  $crew
     * @return list<array{name: string, job: string}>
     */
    private static function crew(array $crew): array
    {
        return array_values(collect($crew)
            ->whereIn('job', ['Director', 'Screenplay', 'Writer'])
            ->groupBy('id')
            ->map(fn ($jobs) => [
                'name' => $jobs->pluck('name')->first(),
                'job' => $jobs->pluck('job')->unique()->implode(', '),
            ])
            ->sortByDesc(fn (array $person) => str_contains($person['job'], 'Director'))
            ->take(4)
            ->all());
    }

    /** @param  list<array<string, mixed>>  $videos */
    private static function trailer(array $videos): ?string
    {
        $trailers = collect($videos)->where('site', 'YouTube')->where('type', 'Trailer');
        $trailer = $trailers->firstWhere('official', true) ?? $trailers->first();

        return $trailer ? 'https://www.youtube-nocookie.com/embed/'.rawurlencode($trailer['key']) : null;
    }
}
