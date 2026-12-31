<?php

namespace App\Livewire;

use App\Rooms\Matcher;
use App\Tmdb\Client;
use App\Tmdb\Service;
use App\Tmdb\Title;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class CompareCatalogues extends Component
{
    use RemembersRegion;

    private const NETFLIX = 8;

    public string $leftRegion = '';

    public string $rightRegion = '';

    public ?int $leftService = null;

    public ?int $rightService = null;

    public function mount(Client $tmdb): void
    {
        $this->leftRegion = $this->guessRegion($tmdb);
        $this->rightRegion = collect(['US', 'GB', ...array_keys($tmdb->regions())])
            ->first(fn (string $region) => $region !== $this->leftRegion && isset($tmdb->regions()[$region]), $this->leftRegion);
    }

    public function render(Client $tmdb, Matcher $matcher): View
    {
        $regions = $tmdb->regions();
        $this->leftRegion = isset($regions[$this->leftRegion]) ? $this->leftRegion : 'US';
        $this->rightRegion = isset($regions[$this->rightRegion]) ? $this->rightRegion : 'US';
        $this->leftService = $this->available($tmdb, $this->leftRegion, $this->leftService);
        $this->rightService = $this->available($tmdb, $this->rightRegion, $this->rightService);

        $result = $this->leftService && $this->rightService ? $matcher->compare(
            ['region' => $this->leftRegion, 'service' => $this->leftService],
            ['region' => $this->rightRegion, 'service' => $this->rightService],
        ) : ['left' => collect(), 'both' => collect(), 'right' => collect()];

        return view('livewire.compare-catalogues', [
            ...$result,
            'strip' => $result['both']->filter(fn (Title $movie) => $movie->backdropPath !== null)->take(12)->values(),
            'total' => array_sum(array_map(count(...), $result)),
            'regions' => array_map(self::withArticle(...), $regions),
            'leftServices' => $tmdb->services($this->leftRegion),
            'rightServices' => $tmdb->services($this->rightRegion),
        ]);
    }

    /** So it reads well in a sentence: "I'm in the Netherlands". */
    private static function withArticle(string $country): string
    {
        $needs = '/^(United|Netherlands|Philippines|Bahamas|Maldives|Seychelles|Dominican|Czech Republic|Holy See|Gambia|Cayman|Faroe|Isle|Turks)/';

        return preg_match($needs, $country) ? "the {$country}" : $country;
    }

    /** Keeps the picked service if the country has it, otherwise falls back to Netflix or the biggest one. */
    private function available(Client $tmdb, string $region, ?int $picked): ?int
    {
        $ids = $tmdb->services($region)->map(fn (Service $service) => $service->id);

        return collect([$picked, self::NETFLIX])->first(fn (?int $id) => $id !== null && $ids->contains($id), $ids->first());
    }
}
