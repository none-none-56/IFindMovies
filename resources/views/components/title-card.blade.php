@props(['title'])

<a href="{{ $title->url() }}" class="group block">
    <x-poster :src="$title->poster()" :alt="$title->title" />
    <h3 class="mt-3 leading-snug font-semibold group-hover:underline">{{ $title->title }}</h3>
    <p class="mt-0.5 flex gap-2 text-sm text-soft">
        <x-score :score="$title->score" />
        {{ $title->releaseDate?->year }}
    </p>
</a>
