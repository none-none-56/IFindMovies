<?php

namespace App\Tmdb;

use Carbon\CarbonImmutable;

readonly class PersonDetails
{
    /**
     * @param  list<Title>  $knownFor
     * @param  list<array{title: Title, character: string}>  $credits
     */
    public function __construct(
        public int $id,
        public string $name,
        public ?string $photo,
        public string $biography,
        public string $life,
        public array $knownFor,
        public array $credits,
    ) {}

    /** @param  array<string, mixed>  $data */
    public static function fromApi(array $data): self
    {
        /** @var list<array<string, mixed>> $cast */
        $cast = $data['combined_credits']['cast'] ?? [];
        $roles = collect($cast)->unique(fn (array $role) => $role['media_type'].$role['id']);
        $title = fn (array $role) => Title::fromApi($role['media_type'], $role, []);

        return new self(
            id: $data['id'],
            name: $data['name'],
            photo: Image::url($data['profile_path'] ?? null, 'h632'),
            biography: $data['biography'] ?? '',
            life: self::life($data),
            knownFor: array_values($roles->sortByDesc('vote_count')->take(5)->map($title)->all()),
            credits: array_values($roles
                ->map(fn (array $role) => ['title' => $title($role), 'character' => $role['character'] ?? ''])
                ->sortByDesc(fn (array $credit) => $credit['title']->releaseDate->timestamp ?? PHP_INT_MAX)
                ->all()),
        );
    }

    /** @param  array<string, mixed>  $data */
    private static function life(array $data): string
    {
        $format = fn (string $date) => CarbonImmutable::parse($date)->format('M d, Y');

        return implode(' · ', array_filter([
            empty($data['birthday']) ? null : 'Born '.$format($data['birthday']),
            empty($data['deathday']) ? null : 'Died '.$format($data['deathday']),
            $data['place_of_birth'] ?? null,
        ]));
    }
}
