<?php

namespace Tests\Feature;

use App\Livewire\SearchDropdown;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class SearchDropdownTest extends TestCase
{
    public function test_it_finds_movies(): void
    {
        $this->fakeTmdb(['*/search/movie*' => Http::response(['results' => [$this->movie()]])]);

        Livewire::test(SearchDropdown::class)
            ->set('search', 'fake')
            ->assertSee(['Fake Movie', '(2020)']);
    }

    public function test_special_characters_reach_tmdb_intact(): void
    {
        $this->fakeTmdb(['*/search/movie*' => Http::response(['results' => []])]);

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
        $this->fakeTmdb(['*/search/movie*' => Http::response(status: 500)]);

        Livewire::test(SearchDropdown::class)
            ->set('search', 'fake')
            ->assertSee("Search isn't working right now", escape: false);
    }
}
