<?php

namespace App\Tmdb;

readonly class SearchResult
{
    public function __construct(
        public string $key,
        public string $name,
        public string $url,
        public string $detail,
        public ?string $image,
    ) {}

    /** @param  array<string, mixed>  $data */
    public static function fromApi(array $data): self
    {
        $type = $data['media_type'];

        if ($type === 'person') {
            return new self("person-{$data['id']}", $data['name'], route('actors.show', $data['id']),
                ($data['known_for_department'] ?? '') === 'Acting' ? 'Actor' : 'Person', Image::url($data['profile_path'] ?? null, 'w92'));
        }

        $title = Title::fromApi($type, $data, []);

        return new self("{$type}-{$title->id}", $title->title, $title->url(),
            implode(', ', array_filter([$type === 'tv' ? 'TV show' : 'Movie', $title->releaseDate?->year])),
            $title->poster('w92'));
    }
}
