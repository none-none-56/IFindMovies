<div @unless ($choosing) wire:poll.4s @endunless>
    <h1 class="sr-only">What can we all watch?</h1>

    <div class="flex flex-wrap items-center justify-between gap-x-12 px-4 pb-3 text-lg sm:px-14">
        @if ($matches !== null)
            <p class="py-2.5">
                Tonight we want
                <select class="blank text-gold" aria-label="Mood" wire:key="mood-{{ $room->mood?->value }}" @change="$wire.setMood($event.target.value || null)">
                    @foreach ([null, ...App\Rooms\Mood::cases()] as $mood)
                        <option value="{{ $mood?->value }}" @selected($room->mood === $mood)>{{ $mood?->label() ?? 'anything' }}</option>
                    @endforeach
                </select>
                and have
                <select class="blank text-gold" aria-label="Time you have" wire:key="time-{{ $room->max_minutes }}" @change="$wire.setMinutes(Number($event.target.value) || null)">
                    @foreach ([null, ...App\Livewire\WatchRoom::MINUTES] as $minutes)
                        <option value="{{ $minutes }}" @selected($room->max_minutes === $minutes)>{{ $minutes ? "up to {$minutes} minutes" : 'all night' }}</option>
                    @endforeach
                </select>.
            </p>
        @else
            <p class="py-2.5 text-dim">This room closes on {{ $room->expires_at->format('M d') }}.</p>
        @endif

        <div class="flex min-w-0 items-center gap-4" x-data="{ copied: false }">
            <input type="text" readonly value="{{ route('rooms.show', $room) }}" aria-label="Room link" x-ref="link"
                @focus="$el.select()" class="w-56 min-w-0 truncate bg-transparent text-dim">
            {{-- The clipboard only works over HTTPS, so fall back to selecting the link --}}
            <x-button type="button" quiet class="shrink-0" @click="
                $refs.link.select();
                navigator.clipboard?.writeText($refs.link.value).then(() => { copied = true; setTimeout(() => copied = false, 2000) });
            "><span x-text="copied ? 'Copied' : 'Copy room link'">Copy room link</span></x-button>
        </div>
    </div>

    @if ($choosing)
        <form wire:submit="save" class="mx-auto max-w-4xl space-y-10 px-4 pt-10">
            <div class="text-center">
                <x-headline as="h2" :text="$member ? 'Change your details' : 'Join the room'" />
                @if (! $member && $members->isNotEmpty())
                    <p class="subtitle mt-6 text-xl">{{ $members->pluck('name')->join(', ', ' and ') }} {{ $members->count() === 1 ? 'is' : 'are' }} already here.</p>
                @endif
            </div>

            <div class="grid gap-8 sm:grid-cols-2">
                <div>
                    <label for="name" class="text-dim">Your name</label>
                    <input id="name" type="text" wire:model="name" maxlength="30" autocomplete="given-name"
                        class="mt-1 block w-full border-b border-dim bg-transparent py-2.5 text-lg text-light">
                    @error('name') <p class="mt-2 text-[#ff9d8a]">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="region" class="text-dim">Country you're watching from</label>
                    <x-region-select :regions="$regions" id="region" wire:model.live="region" class="mt-1 block max-w-none!" />
                    @error('region') <p class="mt-2 text-[#ff9d8a]">{{ $message }}</p> @enderror
                </div>
            </div>

            <fieldset x-data="{ filter: '' }" wire:key="services-{{ $region }}">
                <legend class="text-dim">Services you can use</legend>
                <input type="search" x-model="filter" placeholder="Find a service" aria-label="Find a service"
                    class="mt-1 w-full border-b border-line bg-transparent py-2.5 text-lg text-light placeholder:text-dim sm:w-72">
                <div class="mt-4 grid max-h-96 overflow-y-auto p-1 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($available as $service)
                        <label wire:key="service-{{ $service->id }}" x-show="@js(mb_strtolower($service->name)).includes(filter.toLowerCase())"
                            class="flex min-h-14 cursor-pointer items-center gap-3 px-3 text-lg hover:text-light has-checked:bg-gold has-checked:text-black has-focus-visible:outline-2 has-focus-visible:outline-light">
                            <input type="checkbox" wire:model="services" value="{{ $service->id }}" class="sr-only">
                            <x-service-logo :service="$service" />
                            {{ $service->name }}
                        </label>
                    @empty
                        <p>We don't have streaming data for this country.</p>
                    @endforelse
                </div>
                @error('services') <p class="mt-2 text-[#ff9d8a]">{{ $message }}</p> @enderror
                @error('services.*') <p class="mt-2 text-[#ff9d8a]">{{ $message }}</p> @enderror
            </fieldset>

            <div class="flex flex-wrap items-center gap-8">
                <x-button type="submit" wire:loading.attr="disabled" wire:target="save">{{ $member ? 'Save' : 'Join' }}</x-button>
                @if ($member)
                    <x-button type="button" quiet wire:click="cancel">Cancel</x-button>
                    <button type="button" wire:click="leave" wire:confirm="Leave this room? Your votes will be removed."
                        class="ml-auto min-h-12 cursor-pointer text-lg text-[#ff9d8a] hover:text-light">Leave the room</button>
                @endif
            </div>
        </form>
    @elseif ($matches === null)
        <x-film class="flex min-h-[min(46rem,78vh)] flex-col items-center justify-end gap-6 px-4 pt-56 pb-14 text-center">
            <x-headline as="h2" text="Waiting for a friend" />
            <p class="subtitle text-xl">You're the first one here. Send the link, and movies show up as soon as someone joins.</p>
            <x-button type="button" quiet wire:click="edit">Change your details</x-button>
        </x-film>
    @else
        @if ($winner)
            <section wire:key="winner-{{ $winner->id }}-{{ $pick ? $room->pick_round : 'agreed' }}" aria-live="polite" class="mb-20"
                x-data="reel({{ Js::from($pick ? $reel : []) }}, {{ Js::from($winner->backdrop()) }})">
                <x-film :src="$winner->backdrop()" class="pull-focus flex min-h-[min(46rem,82vh)] flex-col items-center justify-end gap-5 px-4 pt-56 pb-12 text-center">
                    <template x-if="spinning"><img :src="still" alt="" class="z-10!"></template>
                    <p class="subtitle text-xl sm:text-2xl">{{ $pick ? "Settled. Tonight you're watching" : 'You all want to watch' }}</p>
                    <a href="{{ $winner->url() }}"><x-headline as="h2" :text="$winner->title" /></a>
                    <x-credits class="mt-3">
                        @foreach ($members as $other)
                            <dt>{{ $other->name }}</dt>
                            <dd>on {{ $watchOn($winner)[$other->id] ?: 'one of their services' }}</dd>
                        @endforeach
                    </x-credits>
                    @if ($pick)
                        <div class="flex flex-wrap justify-center gap-x-10">
                            <x-button type="button" quiet wire:click="settle">Pick another</x-button>
                            <x-button type="button" quiet wire:click="clearPick">Keep voting</x-button>
                        </div>
                    @elseif ($agreed->count() > 1)
                        <p class="text-lg text-dim">You also agree on {{ $agreed->slice(1, 3)->pluck('title')->join(', ', ' and ') }}.</p>
                    @endif
                </x-film>
            </section>
        @endif

        @if ($deck->isNotEmpty())
            @php($movie = $deck->first())
            @php($next = $deck->get(1))
            @php($wanted = collect($fans[$movie->id] ?? [])->pluck('name'))
            <section wire:key="card-{{ $movie->id }}" x-data="card({{ $movie->id }})" aria-label="Would you watch this?"
                @keydown.window.left="key($event, false)" @keydown.window.right="key($event, true)">
                <div class="relative touch-pan-y overflow-hidden select-none">
                    <x-film :src="$next?->backdrop()" class="absolute! inset-0 brightness-50" aria-hidden="true" />
                    <div wire:ignore.self x-bind:style="style" class="cursor-grab active:cursor-grabbing"
                        @pointerdown="grab" @pointermove="drag" @pointerup="drop" @pointercancel="drop">
                        <x-film :src="$movie->backdrop()" class="flex min-h-[min(44rem,74vh)] flex-col items-center justify-end gap-6 px-4 pt-56 pb-8 text-center">
                            <x-headline as="h2" :text="$movie->title" />
                            <p class="subtitle text-xl sm:text-2xl">
                                @if ($wanted->isNotEmpty())
                                    {{ $wanted->join(', ', ' and ') }} {{ $wanted->count() === 1 ? 'wants' : 'want' }} to watch this. Do you?
                                @else
                                    Would you watch this tonight?
                                @endif
                            </p>
                        </x-film>
                    </div>
                </div>

                <div class="grid items-start gap-x-14 gap-y-8 px-4 pt-6 sm:px-14 lg:grid-cols-3">
                    <div class="order-2 text-lg leading-relaxed lg:order-none">
                        <p class="line-clamp-5 text-pretty">{{ $movie->overview }}</p>
                        <p class="mt-2 text-dim">
                            {{ $movie->releaseDate?->year }} {{ implode(', ', $movie->genres) }}
                            <a href="{{ $movie->url() }}" target="_blank" class="ml-3 text-gold hover:text-light">Trailer and cast</a>
                        </p>
                    </div>
                    <div class="flex flex-col gap-1">
                        <x-button type="button" @click="answer(true)">I'd watch it</x-button>
                        <button type="button" @click="answer(false)" class="min-h-13 cursor-pointer text-xl hover:text-gold">Not tonight</button>
                        <p class="hidden text-center text-dim lg:block">Or use the left and right arrow keys</p>
                    </div>
                    <div class="order-3 lg:order-none">
                        <x-credits>
                            @foreach ($members as $other)
                                <dt>{{ $other->name }}, {{ $regions[$other->region] ?? $other->region }}</dt>
                                <dd>on {{ $watchOn($movie)[$other->id] ?: $serviceNames[$other->id] }}</dd>
                            @endforeach
                        </x-credits>
                        <p class="text-center"><x-button type="button" quiet wire:click="edit">Change your details</x-button></p>
                    </div>
                </div>
            </section>
        @else
            <div class="px-4 py-16 text-center">
                <x-headline as="h2" :text="$movies->isEmpty() ? 'Nothing in common' : 'That\'s all of them'" />
                <p class="subtitle mt-6 text-xl">
                    @if ($movies->isEmpty())
                        Try another mood, or add more services.
                    @else
                        Settle it, or change the mood to see others.
                    @endif
                </p>
                <p class="mt-4"><x-button type="button" quiet wire:click="edit">Change your details</x-button></p>
            </div>
        @endif

        @if ($movies->isNotEmpty())
            <section class="mt-14">
                <div class="flex flex-wrap items-center justify-between gap-x-8 px-4 sm:px-14">
                    <h2 class="text-2xl text-light">Favorites so far</h2>
                    @unless ($pick)
                        <x-button type="button" quiet wire:click="settle" wire:loading.attr="disabled" wire:target="settle">Settle it for us</x-button>
                    @endunless
                </div>
                @if ($liked->isEmpty())
                    <p class="px-4 text-lg text-dim sm:px-14">Movies people like show up here. If you can't decide, we'll pick one at random and skip anything someone turned down.</p>
                @else
                    <ul class="mt-3 grid gap-5 px-4 sm:grid-cols-2 sm:px-14 lg:grid-cols-4">
                        @foreach ($liked as $movie)
                            <li wire:key="liked-{{ $movie->id }}">
                                <a href="{{ $movie->url() }}" target="_blank" class="group relative flex h-48 flex-col items-center justify-end overflow-hidden p-4 text-center">
                                    <img src="{{ $movie->backdrop('w780') ?? '/img/home.webp' }}" alt=""
                                        class="absolute inset-0 size-full scale-110 object-cover blur-[4px] brightness-60 sepia-50 transition-[filter] duration-500 group-hover:blur-none group-focus-visible:blur-none">
                                    <span class="relative text-xl text-light text-shadow-[0_1px_4px_#000]">{{ $movie->title }}</span>
                                    <span class="relative text-shadow-[0_1px_4px_#000]">{{ collect($fans[$movie->id])->pluck('name')->join(', ', ' and ') }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="mt-20 px-4 sm:px-14">
                <h2 class="text-2xl text-light">Everything you can all stream</h2>
                <div class="mt-6 grid grid-cols-2 gap-x-5 gap-y-9 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
                    @foreach ($movies as $movie)
                        @php($wants = $answered->get($movie->id) === true)
                        <div wire:key="movie-{{ $movie->id }}">
                            <x-title-card :title="$movie" />
                            <button type="button" aria-pressed="{{ $wants ? 'true' : 'false' }}" aria-label="I'd watch {{ $movie->title }}"
                                wire:click="{{ $wants ? 'unrate('.$movie->id.')' : 'rate('.$movie->id.', true)' }}"
                                class="mt-1 min-h-11 cursor-pointer text-gold hover:text-light aria-pressed:bg-gold aria-pressed:px-3 aria-pressed:text-black">I'd watch it</button>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($matches['more'])
            <p class="mt-10 px-4 sm:px-14"><x-button type="button" quiet wire:click="showMore" wire:loading.attr="disabled" wire:target="showMore">Look for more movies</x-button></p>
        @endif
    @endif
</div>
