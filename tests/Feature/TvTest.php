<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TvTest extends TestCase
{
    public function test_it_lists_shows(): void
    {
        $show = ['id' => 4, 'name' => 'Fake Show', 'first_air_date' => '2019-05-06', 'genre_ids' => [35]];
        $this->fakeTmdb([
            '*/tv/popular*' => Http::response(['results' => [$show]]),
            '*/tv/top_rated*' => Http::response(['results' => []]),
        ]);

        $this->get('/tv')
            ->assertOk()
            ->assertSee(['Fake Show', 'May 06, 2019', 'Comedy', route('tv.show', 4)]);
    }

    public function test_it_shows_seasons_and_creators(): void
    {
        $this->fakeTmdb(['*/tv/4?*' => Http::response([
            'id' => 4,
            'name' => 'Fake Show',
            'number_of_seasons' => 3,
            'created_by' => [['name' => 'Some Creator']],
        ])]);

        $this->get('/tv/4')->assertOk()->assertSee(['Fake Show', '3 seasons', 'Some Creator', 'Creator']);
    }

    public function test_unknown_show_is_a_404(): void
    {
        $this->fakeTmdb(['*/tv/9?*' => Http::response([], 404)]);

        $this->get('/tv/9')->assertNotFound();
    }
}
