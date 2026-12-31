<div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6" @unless ($choosing) wire:poll.4s @endunless>
    <section class="flex flex-wrap items-center justify-between gap-x-12 gap-y-8">
        <div>
            <h1 class="font-display text-3xl font-bold lg:text-5xl">What can we all watch?</h1>
            <div class="mt-5 flex max-w-md items-center gap-3" x-data="{ copied: false }">
                <input type="text" readonly value="{{ route('rooms.show', $room) }}" aria-label="Room link" x-ref="link"
                    @focus="$el.select()" class="min-w-0 grow rounded-full border-2 border-line bg-white px-4 py-2">
                {{-- The clipboard only works over HTTPS, so fall back to selecting the link --}}
                <x-button type="button" quiet class="shrink-0 px-5 py-2" @click="
                    $refs.link.select();
                    navigator.clipboard?.writeText($refs.link.value).then(() => { copied = true; setTimeout(() => copied = false, 2000) });
                "><span x-text="copied ? 'Copied' : 'Copy link'">Copy link</span></x-button>
            </div>
            <p class="mt-2 text-sm text-soft">Send this to your friends. The room closes on {{ $room->expires_at->format('M d') }}.</p>
        </div>

        @if ($members->isNotEmpty())
            <ul class="isolate flex flex-wrap pl-4" aria-label="In this room">
                @foreach ($members as $other)
                    <li wire:key="member-{{ $other->id }}" title="{{ $serviceNames[$other->id] }}"
                        class="circle gel-{{ $other->color }} -ml-4 flex size-28 flex-col items-center justify-center px-3 text-center leading-tight sm:size-32">
                        <span class="w-full truncate font-semibold">{{ $other->name }}</span>
                        <span class="line-clamp-2 text-xs">{{ $regions[$other->region] ?? $other->region }}</span>
                        @if ($other->is($member) && ! $choosing)
                            <button type="button" wire:click="edit" class="mt-1 cursor-pointer text-xs font-semibold underline">Change</button>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    @if ($choosing)
        <form wire:submit="save" class="mt-12 space-y-8 rounded-lg bg-white p-6 sm:p-10">
            <h2 class="font-display text-2xl font-semibold">{{ $member ? 'Change your details' : 'Join the room' }}</h2>

            <div class="flex flex-wrap gap-6">
                <div class="w-64">
                    <label for="name" class="font-medium">Your name</label>
                    <input id="name" type="text" wire:model="name" maxlength="30" autocomplete="given-name"
                        class="mt-2 w-full rounded-full border-2 border-ink bg-white px-4 py-2">
                    @error('name') <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p> @enderror
                </div>
                <div class="w-64">
                    <label for="region" class="font-medium">Country you're watching from</label>
                    <x-region-select :regions="$regions" id="region" wire:model.live="region" class="mt-2" />
                    @error('region') <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p> @enderror
                </div>
            </div>

            <fieldset x-data="{ filter: '' }" wire:key="services-{{ $region }}">
                <legend class="font-medium">Services you can use</legend>
                <input type="search" x-model="filter" placeholder="Find a service" aria-label="Find a service"
                    class="mt-2 w-64 rounded-full border-2 border-line bg-white px-4 py-2 placeholder:text-soft">
                <div class="mt-4 flex max-h-80 flex-wrap gap-2 overflow-y-auto p-1">
                    @forelse ($available as $service)
                        <label wire:key="service-{{ $service->id }}" x-show="@js(mb_strtolower($service->name)).includes(filter.toLowerCase())"
                            class="flex cursor-pointer items-center gap-2 rounded-full border-2 border-line py-1.5 pr-4 pl-1.5 font-medium has-checked:border-ink has-checked:bg-sun has-focus-visible:outline-3 has-focus-visible:outline-ink">
                            <input type="checkbox" wire:model="services" value="{{ $service->id }}" class="sr-only">
                            @if ($service->logo)
                                <img src="{{ $service->logo }}" alt="" class="size-8 rounded-full">
                            @else
                                <span class="size-8 rounded-full bg-line"></span>
                            @endif
                            {{ $service->name }}
                        </label>
                    @empty
                        <p>We don't have streaming data for this country.</p>
                    @endforelse
                </div>
                @error('services') <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p> @enderror
                @error('services.*') <p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p> @enderror
            </fieldset>

            <div class="flex flex-wrap items-center gap-6">
                <x-button type="submit" wire:loading.attr="disabled" wire:target="save">{{ $member ? 'Save' : 'Join' }}</x-button>
                @if ($member)
                    <button type="button" wire:click="cancel" class="cursor-pointer font-semibold underline">Cancel</button>
                    <button type="button" wire:click="leave" wire:confirm="Leave this room? Your votes will be removed."
                        class="ml-auto cursor-pointer font-semibold text-red-700 underline">Leave the room</button>
                @endif
            </div>
        </form>
    @elseif ($matches === null)
        <div class="mt-16 max-w-xl">
            <h2 class="font-display text-2xl font-semibold">You're the first one here</h2>
            <p class="mt-3 text-lg text-soft">Send the link to a friend. Movies show up as soon as they join.</p>
        </div>
    @else
        <div class="mt-12 flex flex-wrap gap-x-10 gap-y-5">
            <fieldset>
                <legend class="font-medium">Mood tonight</legend>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach ([null, ...App\Rooms\Mood::cases()] as $mood)
                        <x-chip :on="$room->mood === $mood" wire:click="setMood({{ Js::from($mood?->value) }})">{{ $mood?->label() ?? 'Anything' }}</x-chip>
                    @endforeach
                </div>
            </fieldset>
            <fieldset>
                <legend class="font-medium">Time you have</legend>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach ([null, ...App\Livewire\WatchRoom::MINUTES] as $minutes)
                        <x-chip :on="$room->max_minutes === $minutes" wire:click="setMinutes({{ Js::from($minutes) }})">{{ $minutes ? "Up to {$minutes} min" : 'All night' }}</x-chip>
                    @endforeach
                </div>
            </fieldset>
        </div>

        @if ($winner)
            <section wire:key="winner-{{ $winner->id }}-{{ $pick ? $room->pick_round : 'agreed' }}" aria-live="polite"
                x-data="reel({{ Js::from($pick ? $reel : []) }}, {{ Js::from($winner->poster()) }})"
                class="mt-14 grid items-center gap-x-12 gap-y-6 overflow-x-clip md:grid-cols-[24rem_1fr]">
                <div class="meet relative isolate mx-auto flex aspect-square w-full max-w-96 items-center justify-center" style="--count: {{ $members->count() }}">
                    @foreach ($members as $other)
                        <div class="circle gel-{{ $other->color }}" style="--i: {{ $loop->index }}" aria-hidden="true"></div>
                    @endforeach
                    <div class="relative w-2/5">
                        @if ($winner->posterPath)
                            <img src="{{ $winner->poster() }}" :src="poster" alt="" class="aspect-2/3 w-full rounded-lg object-cover">
                        @else
                            <x-poster :src="null" :alt="$winner->title" />
                        @endif
                    </div>
                </div>
                <div :class="spinning && 'invisible'">
                    <p class="text-lg text-soft">{{ $pick ? 'Settled. Tonight you\'re watching' : 'You all want to watch' }}</p>
                    <h2 class="mt-2 font-display text-4xl leading-tight font-bold text-balance lg:text-6xl">
                        <a href="{{ $winner->url() }}" class="hover:underline">{{ $winner->title }}</a>
                    </h2>
                    <ul class="mt-6 space-y-2">
                        @foreach ($members as $other)
                            <li class="flex items-center gap-3"><x-member-dot :member="$other" /> {{ $other->name }} on {{ $watchOn[$other->id] ?: 'one of their services' }}</li>
                        @endforeach
                    </ul>
                    @if ($pick)
                        <p class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3">
                            <x-button type="button" quiet class="px-5 py-2.5" wire:click="settle">Pick another</x-button>
                            <button type="button" wire:click="clearPick" class="cursor-pointer font-semibold underline">Keep voting</button>
                        </p>
                    @elseif ($agreed->count() > 1)
                        <p class="mt-6 text-soft">You also agree on {{ $agreed->slice(1, 3)->pluck('title')->join(', ', ' and ') }}.</p>
                    @endif
                </div>
            </section>
        @endif

        <div class="mt-16 grid gap-x-16 gap-y-14 lg:grid-cols-[1fr_22rem]">
            <section>
                <h2 class="font-display text-2xl font-semibold">Would you watch this?</h2>

                @if ($movies->isEmpty())
                    <p class="mt-4 text-lg">{{ $matches['more'] ? 'Nothing in common so far. Look for more, or change the mood.' : 'Nothing in common. Try another mood, or add more services.' }}</p>
                @elseif ($deck->isEmpty())
                    <p class="mt-4 text-lg">You've answered them all. {{ $matches['more'] ? 'Look for more, or settle it.' : 'Time to settle it.' }}</p>
                @else
                    <div class="relative mt-6 max-w-3xl touch-pan-y">
                        @foreach ($deck->reverse() as $movie)
                            @php($top = $loop->last)
                            <article wire:key="card-{{ $movie->id }}-{{ $top ? 'top' : 'next' }}"
                                @if ($top)
                                    x-data="card({{ $movie->id }})" x-bind:style="style" wire:ignore.self
                                    @pointerdown="grab" @pointermove="drag" @pointerup="drop" @pointercancel="drop"
                                    @keydown.window.left="key($event, false)" @keydown.window.right="key($event, true)"
                                @else
                                    aria-hidden="true" inert style="transform: rotate({{ $loop->remaining * 1.5 }}deg)"
                                @endif
                                @class(['grid gap-6 rounded-lg border-2 border-ink bg-white p-5 select-none sm:grid-cols-[15rem_1fr]',
                                    'relative cursor-grab active:cursor-grabbing' => $top, 'absolute inset-0 overflow-hidden' => ! $top])>
                                <div class="mx-auto w-40 sm:w-full"><x-poster :src="$movie->poster()" :alt="$movie->title" draggable="false" /></div>
                                @if ($top)
                                    <div class="flex flex-col">
                                        <h3 class="font-display text-2xl leading-tight font-semibold text-balance">{{ $movie->title }}</h3>
                                        <p class="mt-2 flex flex-wrap gap-x-4 text-soft">
                                            <x-score :score="$movie->score" /> <span>{{ $movie->releaseDate?->year }}</span> <span>{{ implode(', ', $movie->genres) }}</span>
                                        </p>
                                        <p class="mt-4 line-clamp-6 text-pretty">{{ $movie->overview }}</p>
                                        <p class="mt-3 mb-6"><a href="{{ $movie->url() }}" target="_blank" class="font-semibold underline" draggable="false">Trailer and cast</a></p>
                                        <div class="mt-auto flex flex-wrap gap-3" @pointerdown.stop>
                                            <x-button type="button" quiet class="grow px-5 py-3" @click="answer(false)">Not tonight</x-button>
                                            <x-button type="button" class="grow border-2 border-ink px-5 py-3" @click="answer(true)">I'd watch it</x-button>
                                        </div>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                    <p class="mt-6 text-sm text-soft">Swipe the card, or use the left and right arrow keys.</p>
                @endif
            </section>

            <section>
                <h2 class="font-display text-2xl font-semibold">Getting votes</h2>
                @if ($liked->isEmpty())
                    <p class="mt-4 text-soft">Movies people like show up here.</p>
                @endif
                <ol class="mt-4 divide-y divide-line">
                    @foreach ($liked as $movie)
                        <li wire:key="liked-{{ $movie->id }}" class="flex items-center gap-4 py-3">
                            <div class="w-11 shrink-0"><x-poster :src="$movie->poster('w92')" alt="" class="rounded-sm p-0" /></div>
                            <a href="{{ $movie->url() }}" target="_blank" class="min-w-0 grow font-semibold hover:underline">{{ $movie->title }}</a>
                            <span class="flex shrink-0 -space-x-1.5">
                                @foreach ($fans[$movie->id] as $fan) <x-member-dot :member="$fan" /> @endforeach
                            </span>
                        </li>
                    @endforeach
                </ol>
                @if ($movies->isNotEmpty() && ! $pick)
                    <div class="mt-6">
                        <x-button type="button" wire:click="settle" wire:loading.attr="disabled" wire:target="settle">Settle it for us</x-button>
                        <p class="mt-3 text-sm text-soft">Picks one of the best liked movies at random. Anything someone turned down is out.</p>
                    </div>
                @endif
            </section>
        </div>

        @if ($movies->isNotEmpty())
            <section class="mt-20">
                <h2 class="font-display text-2xl font-semibold">Everything you can all stream</h2>
                <div class="mt-6 grid grid-cols-2 gap-x-5 gap-y-9 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
                    @foreach ($movies as $movie)
                        @php($wants = $answered->get($movie->id) === true)
                        <div wire:key="movie-{{ $movie->id }}" class="flex flex-col">
                            <x-title-card :title="$movie" />
                            <div class="mt-3">
                                <x-chip :on="$wants" aria-label="I'd watch {{ $movie->title }}"
                                    wire:click="{{ $wants ? 'unrate('.$movie->id.')' : 'rate('.$movie->id.', true)' }}">I'd watch it</x-chip>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($matches['more'])
            <div class="mt-12"><x-button type="button" quiet wire:click="showMore" wire:loading.attr="disabled" wire:target="showMore">Look for more</x-button></div>
        @endif
    @endif
</div>
