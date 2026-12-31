<div>
    <x-film class="flex min-h-[min(46rem,82vh)] flex-col items-center justify-end gap-7 px-4 pt-56 pb-10 text-center">
        <x-headline text="What can we both watch?" />
        <p class="subtitle text-xl leading-loose sm:text-2xl sm:leading-loose">
            @foreach (['left' => $leftServices, 'right' => $rightServices] as $side => $services)
                <span class="block">
                    {{ $side === 'left' ? "I'm in" : "You're in" }}
                    <select class="blank" wire:model.live="{{ $side }}Region" aria-label="{{ $side === 'left' ? 'Your' : 'Their' }} country">
                        @foreach ($regions as $code => $name)
                            <option value="{{ $code }}">{{ $name }}</option>
                        @endforeach
                    </select>
                    with
                    <select class="blank" wire:model.live="{{ $side }}Service" wire:key="{{ $side }}-{{ $side === 'left' ? $leftRegion : $rightRegion }}"
                        aria-label="{{ $side === 'left' ? 'Your' : 'Their' }} service">
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                        @endforeach
                    </select>.
                </span>
            @endforeach
        </p>
    </x-film>

    <div class="pt-12 text-center" wire:loading.class="opacity-60">
        <p class="px-4 text-xl text-light" aria-live="polite">
            @if ($total)
                You share {{ count($both) }} of the {{ $total }} most popular movies.
            @else
                We don't have movies for one of these. Try another service.
            @endif
        </p>

        @if ($strip->isNotEmpty())
            <section class="mt-8" aria-label="Movies you share" wire:key="strip-{{ $strip->pluck('id')->implode('-') }}"
                x-data="strip({{ Js::from($strip->map(fn ($movie) => ['title' => $movie->title, 'year' => $movie->releaseDate?->year])) }})">
                <div class="strip">
                    @foreach ($strip as $i => $movie)
                        @php($d = $i > count($strip) / 2 ? $i - count($strip) : $i)
                        <a href="{{ $movie->url() }}" aria-label="{{ $movie->title }}" style="--d: {{ $d }}; --far: {{ abs($d) }}"
                            :style="place({{ $i }})" @focus="focus({{ $i }})" @click="if (distance({{ $i }})) { $event.preventDefault(); focus({{ $i }}) }">
                            <img src="{{ $movie->backdrop('w780') }}" alt="" class="size-full object-cover" draggable="false">
                        </a>
                    @endforeach
                </div>
                <div class="mt-5 flex items-center justify-center gap-4">
                    <x-arrow direction="left" label="Previous movie" @click="focus(at - 1)" />
                    <p class="w-72 text-lg text-dim">
                        <span class="block text-2xl text-light" x-text="movies[at].title">{{ $strip[0]->title }}</span>
                        <span x-text="movies[at].year">{{ $strip[0]->releaseDate?->year }}</span>
                    </p>
                    <x-arrow direction="right" label="Next movie" @click="focus(at + 1)" />
                </div>
            </section>
        @endif

        <div class="mx-auto mt-14 max-w-xl px-4">
            <p class="text-lg">In a room, everyone adds all their services, and you choose a movie together.</p>
            <div class="mt-6"><x-open-room label="Open a room for us" /></div>
            <p class="mt-3 text-dim">Up to {{ App\Models\Room::MAX_MEMBERS }} people. No account needed.</p>
        </div>
    </div>

    @if ($both->isNotEmpty())
        <div class="px-4 pt-20 sm:px-14">
            <x-title-grid title="Everything you share" :titles="$both" />
        </div>
    @endif
</div>
