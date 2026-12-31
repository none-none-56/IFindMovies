<?php

namespace App\Tmdb;

readonly class Service
{
    public function __construct(
        public int $id,
        public string $name,
        public ?string $logo,
    ) {}

    /**
     * One entry per service, since a movie can be on the same one both free and with ads.
     *
     * @param  array<int, array<string, mixed>>  $services
     * @return list<self>
     */
    public static function list(array $services): array
    {
        return array_values(collect($services)
            ->unique('provider_id')
            ->map(fn (array $service) => new self(
                $service['provider_id'],
                $service['provider_name'],
                Image::url($service['logo_path'] ?? null, 'w92'),
            ))
            ->all());
    }
}
