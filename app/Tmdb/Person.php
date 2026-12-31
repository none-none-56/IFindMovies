<?php

namespace App\Tmdb;

readonly class Person
{
    /** @param  list<string>  $knownFor */
    public function __construct(
        public int $id,
        public string $name,
        public ?string $photo,
        public array $knownFor,
    ) {}

    /** @param  array<string, mixed>  $data */
    public static function fromApi(array $data): self
    {
        /** @var list<array<string, mixed>> $knownFor */
        $knownFor = $data['known_for'] ?? [];

        return new self(
            id: $data['id'],
            name: $data['name'],
            photo: Image::url($data['profile_path'] ?? null, 'w342'),
            knownFor: array_map(Title::name(...), array_slice($knownFor, 0, 3)),
        );
    }
}
