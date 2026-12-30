<div class="relative w-full sm:w-72" x-data="{ open: false }"
    @click.outside="open = false"
    @focusout="if (! $el.contains($event.relatedTarget)) open = false"
    @keydown.escape.prevent="open = false"
    @keydown.window.slash="
        if (! $event.target.closest('input, textarea, select, [contenteditable]')) {
            $event.preventDefault();
            $refs.search.focus();
        }
    ">
    <input wire:model.live.debounce.400ms="search" x-ref="search" type="search" maxlength="100" autocomplete="off"
        aria-label="Search movies" placeholder="Search movies (press /)"
        @focus="open = true" @input="open = true"
        class="w-full rounded-full bg-gray-800 px-4 py-2 text-sm placeholder:text-gray-400 focus:outline-2 focus:outline-orange-400">

    @if (mb_strlen($query) > 1)
        <div x-show="open" x-cloak class="absolute z-10 mt-2 w-full overflow-hidden rounded bg-gray-800 text-sm shadow-lg"
            wire:loading.class="opacity-60">
            @if ($failed)
                <p class="p-3">Search isn't working right now. Try again in a minute.</p>
            @else
                @forelse ($results as $movie)
                    <a href="{{ route('movies.show', $movie->id) }}" wire:key="{{ $movie->id }}"
                        class="flex items-center gap-3 border-b border-gray-700 p-3 last:border-0 hover:bg-gray-700 focus:bg-gray-700">
                        <span class="w-8 shrink-0">
                            @if ($movie->posterPath)
                                <img src="{{ $movie->poster('w92') }}" alt="" class="rounded">
                            @endif
                        </span>
                        <span>
                            {{ $movie->title }}
                            @if ($movie->releaseDate)
                                <span class="text-gray-400">({{ $movie->releaseDate->year }})</span>
                            @endif
                        </span>
                    </a>
                @empty
                    <p class="p-3">No results for "{{ $query }}"</p>
                @endforelse
            @endif
        </div>
    @endif
</div>
