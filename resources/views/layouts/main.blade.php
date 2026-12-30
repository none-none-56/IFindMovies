<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') - @endif{{ config('app.name') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="flex min-h-screen flex-col bg-gray-900 font-sans text-white">
    <header class="border-b border-gray-800">
        <nav class="container mx-auto flex flex-col items-center justify-between gap-4 px-4 py-5 sm:flex-row">
            <a href="{{ route('movies.index') }}" class="flex items-center gap-3 text-xl font-bold hover:opacity-75">
                <img src="/favicon.svg" alt="" class="size-8">
                IFindMovies
            </a>
            <livewire:search-dropdown />
        </nav>
    </header>

    <main class="grow">
        @yield('content')
    </main>

    <footer class="border-t border-gray-800">
        <p class="container mx-auto px-4 py-6 text-sm text-gray-400">
            This product uses the <a href="https://www.themoviedb.org" class="underline hover:text-white">TMDB</a> API
            but is not endorsed or certified by TMDB.
        </p>
    </footer>

    @livewireScripts
</body>
</html>
