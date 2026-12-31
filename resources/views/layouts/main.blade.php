<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') - @endif{{ config('app.name') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @yield('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="flex min-h-screen flex-col overflow-x-clip bg-paper font-sans text-ink">
    <header class="relative z-20">
        <nav class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-8 gap-y-3 px-4 py-5 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-display text-lg font-semibold">
                <img src="/favicon.svg" alt="" class="size-9">
                IFindMovies
            </a>
            <ul class="order-3 flex w-full gap-6 lg:order-none lg:w-auto">
                <x-nav-link route="movies" label="Movies" />
                <x-nav-link route="tv" label="TV shows" />
                <x-nav-link route="actors" label="Actors" />
            </ul>
            <div class="order-4 w-full lg:order-none lg:ml-auto lg:w-72"><livewire:search-dropdown /></div>
            <div class="ml-auto lg:ml-0"><x-open-room class="px-5 py-2.5 text-sm" /></div>
        </nav>
    </header>

    <main class="grow">
        @yield('content')
    </main>

    <footer class="mt-24 border-t border-line">
        <div class="mx-auto flex max-w-7xl items-center gap-4 px-4 py-8 text-sm text-soft sm:px-6">
            <a href="https://www.themoviedb.org" class="shrink-0"><img src="/tmdb.svg" alt="TMDB" class="size-10"></a>
            <p>
                This product uses the TMDB API but is not endorsed or certified by TMDB.
                Streaming data from <a href="https://www.justwatch.com" class="underline hover:text-ink">JustWatch</a>.
            </p>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
