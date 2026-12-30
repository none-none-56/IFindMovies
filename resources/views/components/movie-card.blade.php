@props(['movie'])

<a href="{{ route('movies.show', $movie->id) }}" class="group block">
    <x-poster :src="$movie->poster()" :alt="$movie->title" class="transition group-hover:opacity-75" />

    <h3 class="mt-3 text-lg leading-snug group-hover:text-gray-300">{{ $movie->title }}</h3>
    <p class="mt-1 flex flex-wrap items-center gap-x-2 text-sm text-gray-400">
        <x-score :score="$movie->score" />
        @if ($movie->releaseDate)
            <span>{{ $movie->releaseDate->format('M d, Y') }}</span>
        @endif
    </p>
    <p class="text-sm text-gray-400">{{ implode(', ', $movie->genres) }}</p>
</a>
