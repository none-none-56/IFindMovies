<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ActorsTest extends TestCase
{
    public function test_it_lists_popular_actors(): void
    {
        $this->fakeTmdb(['*/person/popular*' => Http::response(['results' => [
            ['id' => 5, 'name' => 'Some Actor', 'known_for' => [['title' => 'Fake Movie'], ['name' => 'Fake Show']]],
        ]])]);

        $this->get('/actors')->assertOk()->assertSee(['Some Actor', 'Fake Movie, Fake Show', route('actors.show', 5)]);
    }

    public function test_it_shows_roles_newest_first(): void
    {
        $this->fakeTmdb(['*/person/5?*' => Http::response([
            'id' => 5,
            'name' => 'Some Actor',
            'birthday' => '1980-02-03',
            'place_of_birth' => 'Ramallah',
            'biography' => '',
            'combined_credits' => ['cast' => [
                $this->movie(['media_type' => 'movie', 'character' => 'Hero']),
                ['media_type' => 'tv', 'id' => 4, 'name' => 'Fake Show', 'first_air_date' => '2023-01-01', 'character' => 'Villain'],
                ['media_type' => 'movie', 'id' => 6, 'title' => 'Next Movie', 'release_date' => ''],
            ]],
        ])]);

        $this->get('/actors/5')
            ->assertOk()
            ->assertSee(['Born Feb 03, 1980 · Ramallah', 'No biography yet.'])
            ->assertSeeInOrder(['All roles', 'TBA', 'Next Movie', '2023', 'Fake Show', 'as Villain', '2020', 'Fake Movie', 'as Hero']);
    }

    public function test_unknown_actor_is_a_404(): void
    {
        $this->fakeTmdb(['*/person/9?*' => Http::response([], 404)]);

        $this->get('/actors/9')->assertNotFound();
    }
}
