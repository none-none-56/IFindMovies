<div class="relative w-full" x-data="{ open: false }"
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
        aria-label="Search movies, TV shows and actors" placeholder="Search" title="Press / to search"
        @focus="open = true" @input="open = true"
        class="w-full border-b border-line bg-transparent py-2 text-light placeholder:text-dim focus:border-gold focus:outline-none">

    @if (mb_strlen($query) > 1)
        <div x-show="open" x-cloak class="absolute z-10 right-0 mt-2 w-full min-w-72 overflow-hidden border border-line bg-night text-base"
            wire:loading.class="opacity-60">
            @if ($failed)
                <p class="p-3">Search isn't working right now. Try again in a minute.</p>
            @else
                @forelse ($results as $result)
                    <a href="{{ $result->url }}" wire:key="{{ $result->key }}"
                        class="flex items-center gap-3 border-b border-line p-3 last:border-0 hover:bg-black focus:bg-black">
                        <span class="w-8 shrink-0">
                            @if ($result->image)
                                <img src="{{ $result->image }}" alt="" class="warm">
                            @endif
                        </span>
                        <span>
                            {{ $result->name }}
                            <span class="block text-sm text-dim">{{ $result->detail }}</span>
                        </span>
                    </a>
                @empty
                    <p class="p-3">No results for "{{ $query }}"</p>
                @endforelse
            @endif
        </div>
    @endif
</div>
