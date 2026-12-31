<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Http::preventStrayRequests();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function movie(array $overrides = []): array
    {
        return [
            'id' => 1,
            'title' => 'Fake Movie',
            'poster_path' => '/poster.jpg',
            'release_date' => '2020-07-24',
            'vote_average' => 8.2,
            'vote_count' => 100,
            'genre_ids' => [35],
            'overview' => 'A movie that does not exist.',
            ...$overrides,
        ];
    }

    /** @param  array<string, mixed>  $responses */
    protected function fakeTmdb(array $responses = []): void
    {
        Http::fake([
            ...$responses,
            '*/genre/*/list*' => Http::response(['genres' => [['id' => 35, 'name' => 'Comedy']]]),
            '*/watch/providers/regions*' => Http::response(['results' => [
                ['iso_3166_1' => 'US', 'english_name' => 'United States of America'],
                ['iso_3166_1' => 'SE', 'english_name' => 'Sweden'],
                ['iso_3166_1' => 'NL', 'english_name' => 'Netherlands'],
            ]]),
        ]);
    }
}
