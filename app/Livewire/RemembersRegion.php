<?php

namespace App\Livewire;

use App\Tmdb\Client;

trait RemembersRegion
{
    /** The country picked last time, or a guess from the browser's language. */
    protected function guessRegion(Client $tmdb): string
    {
        $fromBrowser = substr(strrchr((string) request()->getPreferredLanguage(), '_') ?: '', 1);

        return collect([session('region'), $fromBrowser])
            ->first(fn (mixed $region) => is_string($region) && isset($tmdb->regions()[$region]), 'US');
    }

    protected function rememberRegion(string $region): void
    {
        session(['region' => $region]);
    }
}
