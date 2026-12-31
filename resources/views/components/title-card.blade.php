@props(['title'])

<a href="{{ $title->url() }}" class="group block">
    <x-poster :src="$title->poster()" :alt="$title->title" />
    <h3 class="mt-3 text-lg leading-snug text-light group-hover:text-gold">{{ $title->title }}</h3>
    <p class="flex gap-2 text-dim">
        <x-score :score="$title->score" />
        {{ $title->releaseDate?->year }}
    </p>
</a>
