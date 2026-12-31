<?php

namespace Tests\Feature;

use App\Livewire\SearchDropdown;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class SearchDropdownTest extends TestCase
{
    public function test_it_finds_movies_shows_and_actors(): void
    {
        $this->fakeTmdb(['*/search/multi*' => Http::response(['results' => [
            $this->movie(['media_type' => 'movie']),
            ['media_type' => 'tv', 'id' => 2, 'name' => 'Fake Show', 'first_air_date' => '2019-01-01'],
            ['media_type' => 'person', 'id' => 3, 'name' => 'Fake Actor', 'known_for_department' => 'Acting'],
        ]])]);

        Livewire::test(SearchDropdown::class)
            ->set('search', 'fake')
            ->assertSeeInOrder(['Fake Movie', 'Movie, 2020', 'Fake Show', 'TV show, 2019', 'Fake Actor', 'Actor'])
            ->assertSee([route('movies.show', 1), route('tv.show', 2), route('actors.show', 3)]);
    }

    public function test_special_characters_reach_tmdb_intact(): void
    {
        $this->fakeTmdb(['*/search/multi*' => Http::response(['results' => []])]);

        Livewire::test(SearchDropdown::class)
            ->set('search', 'Fast & Furious')
            ->assertSee(['No results for', 'fast & furious']);

        Http::assertSent(fn (Request $request) => ($request->data()['query'] ?? null) === 'fast & furious');
    }

    public function test_a_single_letter_does_not_search(): void
    {
        $this->fakeTmdb();

        Livewire::test(SearchDropdown::class)->set('search', 'a')->assertDontSee('No results');

        Http::assertNothingSent();
    }

    public function test_it_says_when_search_is_down(): void
    {
        $this->fakeTmdb(['*/search/multi*' => Http::response(status: 500)]);

        Livewire::test(SearchDropdown::class)
            ->set('search', 'fake')
            ->assertSee("Search isn't working right now", escape: false);
    }
}
