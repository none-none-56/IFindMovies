<?php

namespace App\Livewire;

use App\Tmdb\Client;
use App\Tmdb\TmdbUnavailable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Component;

class SearchDropdown extends Component
{
    public string $search = '';

    public function render(Client $tmdb): View
    {
        $query = Str::of($this->search)->squish()->lower()->limit(100, '')->toString();
        $results = collect();
        $failed = false;

        if (mb_strlen($query) > 1) {
            try {
                $results = $tmdb->search($query)->take(7);
            } catch (TmdbUnavailable $e) {
                report($e);
                $failed = true;
            }
        }

        return view('livewire.search-dropdown', compact('query', 'results', 'failed'));
    }
}
