<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-black">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title>@hasSection('title')@yield('title') - @endif{{ config('app.name') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @yield('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="flex min-h-screen flex-col overflow-x-clip bg-black font-sans text-cream">
    <header class="relative z-20 flex flex-wrap items-center gap-x-9 px-4 py-3 text-lg sm:px-14">
        <a href="{{ route('home') }}" class="py-2 text-xl font-medium text-light hover:text-gold">IFindMovies</a>
        <div class="order-last w-full sm:order-none sm:ml-auto sm:w-56"><livewire:search-dropdown /></div>
        <nav class="order-last w-full sm:order-none sm:w-auto">
            <ul class="flex gap-8">
                <x-nav-link route="movies" label="Movies" />
                <x-nav-link route="tv" label="TV shows" />
                <x-nav-link route="actors" label="Actors" />
            </ul>
        </nav>
        <div class="ml-auto sm:ml-0"><x-open-room quiet /></div>
    </header>

    <main class="grow">
        @yield('content')
    </main>

    <footer class="mt-24 flex items-center gap-5 px-4 py-10 text-dim sm:px-14">
        <a href="https://www.themoviedb.org" class="shrink-0"><img src="/tmdb.svg" alt="TMDB" class="size-10"></a>
        <p>
            This product uses the TMDB API but is not endorsed or certified by TMDB.
            Streaming data from <a href="https://www.justwatch.com" class="underline hover:text-gold">JustWatch</a>.
        </p>
    </footer>

    @livewireScripts
</body>
</html>
