<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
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
            '*/genre/movie/list*' => Http::response(['genres' => [['id' => 35, 'name' => 'Comedy']]]),
        ]);
    }
}
