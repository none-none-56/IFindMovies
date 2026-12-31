@php($percent = $total ? count($both) / $total : 0)
<div>
    <div class="mx-auto max-w-5xl px-4 pt-8 pb-10 text-center sm:px-6">
        <h1 class="font-display text-4xl leading-tight font-bold text-balance sm:text-6xl">What can we both watch?</h1>
        <p class="mx-auto mt-5 max-w-xl text-lg text-pretty text-soft">
            The same service has different movies in every country. Pick two and see what they share.
        </p>
    </div>

    <div class="px-4 sm:px-6">
        <div class="venn" style="--shared: {{ round(min($percent * 1.6, 1), 2) }}" wire:loading.class="opacity-70">
            <div class="circle gel-0" aria-hidden="true"></div>
            <div class="circle gel-1" aria-hidden="true"></div>

            @foreach (['left' => ['You', $left, $leftServices], 'both' => null, 'right' => ['Your friend', $right, $rightServices]] as $side => $data)
                @if ($side === 'both')
                    <div class="flex flex-col items-center justify-center gap-2 py-2" role="group" aria-label="On both">
                        @if ($both->isNotEmpty())
                            {{-- One, two, one: the shape of the overlap --}}
                            @foreach ([[0, 1], [1, 2], [3, 1]] as [$from, $length])
                                <div @class(['justify-center gap-2 lg:flex', 'flex' => $length === 2, 'hidden' => $length === 1])>
                                    @foreach ($both->slice($from, $length) as $movie)
                                        <a href="{{ $movie->url() }}" wire:key="both-{{ $movie->id }}" class="w-24 transition-transform hover:scale-105">
                                            <x-poster :src="$movie->poster('w342')" :alt="$movie->title" class="text-xs" />
                                        </a>
                                    @endforeach
                                </div>
                            @endforeach
                        @else
                            <p class="max-w-36 text-center font-semibold">Nothing popular in common</p>
                        @endif
                    </div>
                @else
                    <div @class(['flex flex-col items-center gap-3 self-center px-6', 'lg:pl-10' => $side === 'left', 'lg:pr-10' => $side === 'right'])>
                        <h2 class="font-display text-xl font-semibold">{{ $data[0] }}</h2>
                        <x-region-select :regions="$regions" wire:model.live="{{ $side }}Region" aria-label="{{ $data[0] }}: country" />
                        <x-select wire:model.live="{{ $side }}Service" wire:key="{{ $side }}-services-{{ $side === 'left' ? $leftRegion : $rightRegion }}" aria-label="{{ $data[0] }}: service">
                            @foreach ($data[2] as $service)
                                <option value="{{ $service->id }}">{{ $service->name }}</option>
                            @endforeach
                        </x-select>
                        @if ($data[1]->isNotEmpty())
                            <div class="mt-3 hidden gap-2 lg:flex">
                                @foreach ($data[1]->take(3) as $movie)
                                    <a href="{{ $movie->url() }}" wire:key="{{ $side }}-{{ $movie->id }}" class="w-20 transition-transform hover:scale-105">
                                        <x-poster :src="$movie->poster('w342')" :alt="$movie->title" class="text-xs" />
                                    </a>
                                @endforeach
                            </div>
                            <p class="hidden text-sm font-medium lg:block">Only here: {{ count($data[1]) }}</p>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    <div class="mx-auto max-w-3xl px-4 pt-10 text-center sm:px-6" aria-live="polite">
        @if ($total)
            <p class="font-display text-xl font-semibold text-balance sm:text-2xl">
                You share {{ count($both) }} of the {{ $total }} most popular movies.
            </p>
        @else
            <p class="font-display text-xl font-semibold">We don't have movies for one of these. Try another service.</p>
        @endif
        <p class="mt-3 text-soft">In a room, everyone adds all their services, and you choose a movie together.</p>
        <div class="mt-6"><x-open-room label="Open a room for us" /></div>
        <p class="mt-3 text-sm text-soft">Up to {{ App\Models\Room::MAX_MEMBERS }} people. No account needed.</p>
    </div>

    @if ($both->count() > 4)
        <div class="mx-auto max-w-7xl px-4 pt-20 sm:px-6">
            <x-title-grid title="You can both stream these" :titles="$both->slice(4, 18)" />
        </div>
    @endif
</div>
