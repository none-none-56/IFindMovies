<?php

namespace Tests\Feature;

use App\Livewire\WhereToWatch;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class WhereToWatchTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $netflix = ['provider_id' => 8, 'provider_name' => 'Netflix'];
        $this->fakeTmdb(['*/movie/1?*' => Http::response($this->movie(['watch/providers' => ['results' => [
            'SE' => ['link' => 'https://example.com/se', 'flatrate' => [$netflix], 'ads' => [$netflix]],
            'US' => ['link' => 'https://example.com/us', 'rent' => [['provider_id' => 2, 'provider_name' => 'Apple TV']]],
        ]]]))]);
    }

    public function test_it_shows_services_for_the_picked_country(): void
    {
        Livewire::test(WhereToWatch::class, ['type' => 'movie', 'id' => 1])
            ->assertSet('region', 'US')
            ->assertSee(['Rent', 'Apple TV'])
            ->assertDontSee('Stream</h3>', escape: false)
            ->set('region', 'SE')
            ->assertSee(['Stream', 'https://example.com/se', 'in 1 country'])
            ->assertDontSee('Apple TV')
            ->set('region', 'NL')
            ->assertSee('Not available in Netherlands right now.');
    }

    public function test_it_remembers_the_country(): void
    {
        Livewire::test(WhereToWatch::class, ['type' => 'movie', 'id' => 1])->set('region', 'SE');

        Livewire::test(WhereToWatch::class, ['type' => 'movie', 'id' => 1])->assertSet('region', 'SE');
    }

    public function test_it_guesses_the_country_from_the_browser(): void
    {
        $this->get('/movies/1', ['Accept-Language' => 'sv-SE,sv;q=0.9'])->assertOk()->assertSee('Stream</h3>', escape: false);
    }
}
