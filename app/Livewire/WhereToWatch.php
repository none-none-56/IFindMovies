<?php

namespace App\Livewire;

use App\Tmdb\Client;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class WhereToWatch extends Component
{
    use RemembersRegion;

    #[Locked]
    public string $type;

    #[Locked]
    public int $id;

    public string $region = '';

    public function mount(Client $tmdb): void
    {
        $this->region = $this->guessRegion($tmdb);
    }

    public function updatedRegion(Client $tmdb, string $region): void
    {
        if (isset($tmdb->regions()[$region])) {
            $this->rememberRegion($region);
        }
    }

    public function render(Client $tmdb): View
    {
        $title = $tmdb->title($this->type, $this->id);

        return view('livewire.where-to-watch', [
            'regions' => $tmdb->regions(),
            'offers' => $title?->offersIn($this->region),
            'reach' => array_slice($title?->reach() ?? [], 0, 4, true),
        ]);
    }
}
