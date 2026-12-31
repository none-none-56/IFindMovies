@props(['title'])

<a href="{{ $title->url() }}" class="group block">
    <x-poster :src="$title->poster()" :alt="$title->title" class="transition group-hover:opacity-75" />

    <h3 class="mt-3 text-lg leading-snug group-hover:text-gray-300">{{ $title->title }}</h3>
    <p class="mt-1 flex flex-wrap items-center gap-x-2 text-sm text-gray-400">
        <x-score :score="$title->score" />
        @if ($title->releaseDate)
            <span>{{ $title->releaseDate->format('M d, Y') }}</span>
        @endif
    </p>
    <p class="text-sm text-gray-400">{{ implode(', ', $title->genres) }}</p>
</a>
