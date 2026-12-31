<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') - @endif{{ config('app.name') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @yield('head')
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="flex min-h-screen flex-col bg-gray-900 font-sans text-white">
    <header class="border-b border-gray-800">
        <nav class="container mx-auto flex flex-col items-center justify-between gap-4 px-4 py-5 sm:flex-row">
            <div class="flex flex-col items-center gap-x-10 gap-y-3 md:flex-row">
                <a href="{{ route('movies.index') }}" class="flex items-center gap-3 text-xl font-bold hover:opacity-75">
                    <img src="/favicon.svg" alt="" class="size-8">
                    IFindMovies
                </a>
                <ul class="flex flex-wrap justify-center gap-x-6 gap-y-2">
                    <x-nav-link route="movies" label="Movies" />
                    <x-nav-link route="tv" label="TV shows" />
                    <x-nav-link route="actors" label="Actors" />
                    <x-nav-link route="rooms" label="Watch together" />
                </ul>
            </div>
            <livewire:search-dropdown />
        </nav>
    </header>

    <main class="grow">
        @yield('content')
    </main>

    <footer class="border-t border-gray-800">
        <div class="container mx-auto flex items-center gap-4 px-4 py-6 text-sm text-gray-400">
            <a href="https://www.themoviedb.org" class="shrink-0"><img src="/tmdb.svg" alt="TMDB" class="size-10"></a>
            <p>This product uses the TMDB API but is not endorsed or certified by TMDB.</p>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
