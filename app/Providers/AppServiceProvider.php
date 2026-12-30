<?php

namespace App\Providers;

use App\Tmdb\Client;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Client::class, fn () => new Client(
            (string) config('services.tmdb.url'),
            (string) config('services.tmdb.token'),
        ));
    }
}
