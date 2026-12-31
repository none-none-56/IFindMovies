<?php

namespace Tests\Feature;

use App\Livewire\CompareCatalogues;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class CompareCataloguesTest extends TestCase
{
    public function test_it_splits_movies_by_who_has_them(): void
    {
        $netflix = ['flatrate' => [['provider_id' => 8]]];
        $this->fakeTmdb([
            '*/watch/providers/movie*' => Http::response(['results' => [
                ['provider_id' => 2, 'provider_name' => 'Apple TV'],
                ['provider_id' => 8, 'provider_name' => 'Netflix'],
            ]]),
            '*/discover/movie*' => Http::response(['results' => array_map(
                fn (int $id) => $this->movie(['id' => $id, 'title' => "Movie {$id}"]), [1, 2, 3],
            )]),
            '*/movie/1/watch/providers*' => Http::response(['results' => ['US' => $netflix, 'SE' => $netflix]]),
            '*/movie/2/watch/providers*' => Http::response(['results' => ['US' => $netflix]]),
            '*/movie/3/watch/providers*' => Http::response(['results' => ['SE' => $netflix]]),
        ]);

        Livewire::test(CompareCatalogues::class)
            ->set('rightRegion', 'SE')
            ->assertSet('leftService', 8)
            ->assertViewHas('left', fn ($movies) => $movies->pluck('id')->all() === [2])
            ->assertViewHas('both', fn ($movies) => $movies->pluck('id')->all() === [1])
            ->assertViewHas('right', fn ($movies) => $movies->pluck('id')->all() === [3])
            ->assertSee('You share 1 of the 3 most popular movies.')
            ->set('leftRegion', 'nonsense')
            ->set('leftService', 999)
            ->assertSet('leftRegion', 'US')
            ->assertSet('leftService', 8);
    }

    public function test_home_page_survives_an_outage(): void
    {
        $this->fakeTmdb(['*' => Http::response(status: 500)]);

        $this->get('/')->assertServiceUnavailable()->assertSee('Movies are unavailable');
    }
}
