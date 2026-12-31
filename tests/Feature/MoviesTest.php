<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MoviesTest extends TestCase
{
    public function test_home_page_lists_movies(): void
    {
        $this->fakeTmdb([
            '*/movie/popular*' => Http::response(['results' => [$this->movie()]]),
            '*/movie/now_playing*' => Http::response(['results' => [$this->movie(['id' => 2, 'title' => 'Second Movie'])]]),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Popular movies', 'Fake Movie', '82%', 'Jul 24, 2020', 'Comedy', 'Now playing', 'Second Movie'])
            ->assertSee('not endorsed or certified by TMDB');
    }

    public function test_home_page_is_served_from_cache(): void
    {
        $this->fakeTmdb([
            '*/movie/popular*' => Http::response(['results' => []]),
            '*/movie/now_playing*' => Http::response(['results' => []]),
        ]);

        $this->get('/')->assertOk();
        $this->get('/')->assertOk();

        Http::assertSentCount(3);
    }

    public function test_old_data_is_served_while_tmdb_is_down(): void
    {
        $up = true;
        $this->fakeTmdb([
            '*/movie/popular*' => function () use (&$up) {
                return $up ? Http::response(['results' => [$this->movie()]]) : Http::response(status: 500);
            },
            '*/movie/now_playing*' => Http::response(['results' => []]),
        ]);

        $this->get('/')->assertOk();

        $up = false;
        $this->travel(2)->hours();

        $this->get('/')->assertOk()->assertSee('Fake Movie');
    }

    public function test_movie_page_shows_details(): void
    {
        $this->fakeTmdb(['*/movie/1?*' => Http::response($this->movie([
            'runtime' => 104,
            'genres' => [['id' => 35, 'name' => 'Comedy']],
            'credits' => [
                'cast' => [['id' => 5, 'name' => 'Some Actor', 'character' => 'Hero', 'profile_path' => null]],
                'crew' => [
                    ['id' => 9, 'name' => 'Some Editor', 'job' => 'Editor'],
                    ['id' => 7, 'name' => 'Some Director', 'job' => 'Director'],
                    ['id' => 7, 'name' => 'Some Director', 'job' => 'Writer'],
                ],
            ],
            'videos' => ['results' => [
                ['site' => 'YouTube', 'type' => 'Teaser', 'key' => 'teaser'],
                ['site' => 'YouTube', 'type' => 'Trailer', 'key' => 'abc123', 'official' => true],
            ]],
            'images' => ['backdrops' => [['file_path' => '/backdrop.jpg']]],
        ]))]);

        $this->get('/movies/1')
            ->assertOk()
            ->assertSee(['Fake Movie', '104 min', 'Some Actor', 'Hero', 'Director, Writer', 'abc123', '/backdrop.jpg', route('actors.show', 5)])
            ->assertDontSee(['Some Editor', 'teaser']);
    }

    public function test_movie_page_works_without_optional_data(): void
    {
        $this->fakeTmdb(['*/movie/1?*' => Http::response($this->movie([
            'poster_path' => null,
            'release_date' => '',
            'vote_count' => 0,
        ]))]);

        $this->get('/movies/1')
            ->assertOk()
            ->assertSee('No image')
            ->assertDontSee(['Play trailer', '82%', 'Images']);
    }

    public function test_unknown_movie_is_a_404(): void
    {
        $this->fakeTmdb(['*/movie/999?*' => Http::response(['status_code' => 34], 404)]);

        $this->get('/movies/999')->assertNotFound();
        $this->get('/movies/abc')->assertNotFound();
    }

    public function test_tmdb_outage_shows_a_friendly_page(): void
    {
        $this->fakeTmdb(['*/movie/popular*' => Http::response(status: 500)]);

        $this->get('/')->assertServiceUnavailable()->assertSee('Movies are unavailable');
    }

    public function test_connection_failure_shows_a_friendly_page(): void
    {
        $this->fakeTmdb(['*/movie/1?*' => Http::failedConnection()]);

        $this->get('/movies/1')->assertServiceUnavailable()->assertSee('Movies are unavailable');
    }
}
