<?php

namespace App\Tmdb;

use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

readonly class TitleDetails
{
    /**
     * @param  list<string>  $genres
     * @param  list<array{name: string, job: string}>  $crew
     * @param  list<array{id: int, name: string, character: string, photo: ?string}>  $cast
     * @param  list<array{thumb: string, full: string}>  $images
     * @param  array<string, array<string, mixed>>  $offers  Streaming, rent and buy options by country code
     */
    public function __construct(
        public string $type,
        public int $id,
        public string $title,
        public string $overview,
        public ?string $poster,
        public ?string $backdrop,
        public ?CarbonImmutable $releaseDate,
        public ?string $length,
        public ?int $score,
        public array $genres,
        public array $crew,
        public array $cast,
        public array $images,
        public ?string $trailer,
        public array $offers,
    ) {}

    /** @param  array<string, mixed>  $data */
    public static function fromApi(string $type, array $data): self
    {
        return new self(
            type: $type,
            id: $data['id'],
            title: Title::name($data),
            overview: $data['overview'] ?? '',
            poster: Image::url($data['poster_path'] ?? null, 'w500'),
            backdrop: Image::url($data['backdrop_path'] ?? null, 'w1280'),
            releaseDate: Title::date($data),
            length: self::length($data),
            score: Title::score($data),
            genres: array_column($data['genres'] ?? [], 'name'),
            crew: $type === 'tv'
                ? self::creators($data['created_by'] ?? [])
                : self::crew($data['credits']['crew'] ?? []),
            cast: self::cast($data['credits']['cast'] ?? []),
            images: self::images($data['images']['backdrops'] ?? []),
            trailer: self::trailer($data['videos']['results'] ?? []),
            offers: $data['watch/providers']['results'] ?? [],
        );
    }

    /** @return array{link: ?string, stream: list<Service>, rent: list<Service>, buy: list<Service>} */
    public function offersIn(string $region): array
    {
        $offers = $this->offers[$region] ?? [];

        return [
            'link' => $offers['link'] ?? null,
            'stream' => Service::list([...$offers['flatrate'] ?? [], ...$offers['free'] ?? [], ...$offers['ads'] ?? []]),
            'rent' => Service::list($offers['rent'] ?? []),
            'buy' => Service::list($offers['buy'] ?? []),
        ];
    }

    /**
     * Countries where each service streams it, most countries first.
     *
     * @return array<string, int>
     */
    public function reach(): array
    {
        $reach = [];

        foreach (array_keys($this->offers) as $region) {
            foreach ($this->offersIn($region)['stream'] as $service) {
                $reach[$service->name] = ($reach[$service->name] ?? 0) + 1;
            }
        }

        arsort($reach);

        return $reach;
    }

    /** @param  array<string, mixed>  $data */
    private static function length(array $data): ?string
    {
        if ($data['runtime'] ?? 0) {
            return "{$data['runtime']} min";
        }

        $seasons = $data['number_of_seasons'] ?? 0;

        return $seasons ? $seasons.' '.Str::plural('season', $seasons) : null;
    }

    /**
     * @param  list<array<string, mixed>>  $creators
     * @return list<array{name: string, job: string}>
     */
    private static function creators(array $creators): array
    {
        return array_map(fn (array $person) => ['name' => $person['name'], 'job' => 'Creator'], $creators);
    }

    /**
     * @param  list<array<string, mixed>>  $cast
     * @return list<array{id: int, name: string, character: string, photo: ?string}>
     */
    private static function cast(array $cast): array
    {
        return array_map(fn (array $person) => [
            'id' => $person['id'],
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
