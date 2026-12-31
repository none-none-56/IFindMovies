<div class="container mx-auto space-y-12 px-4 py-12" @unless ($choosing) wire:poll.5s @endunless>
    <section>
        <h1 class="text-4xl font-bold">What can we all watch?</h1>

        <div class="mt-6 flex max-w-xl gap-3" x-data="{ copied: false }">
            <input type="text" readonly value="{{ route('rooms.show', $room) }}" aria-label="Room link" x-ref="link"
                @focus="$el.select()" class="min-w-0 grow rounded bg-gray-800 px-4 py-3 text-gray-300">
            {{-- The clipboard only works over HTTPS, so fall back to selecting the link --}}
            <x-button type="button" class="shrink-0" @click="
                $refs.link.select();
                navigator.clipboard?.writeText($refs.link.value).then(() => { copied = true; setTimeout(() => copied = false, 2000) });
            "><span x-text="copied ? 'Copied' : 'Copy link'">Copy link</span></x-button>
        </div>
        <p class="mt-2 text-sm text-gray-400">Send this link to your friends. The room closes on {{ $room->expires_at->format('M d') }}.</p>
    </section>

    @if ($members->isNotEmpty())
        <section>
            <h2 class="text-lg font-bold tracking-wider text-orange-400 uppercase">In this room</h2>
            <ul class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($members as $other)
                    <li wire:key="member-{{ $other->id }}" class="rounded bg-gray-800 p-4">
                        <p class="font-bold">{{ $other->name }} @if ($other->is($member)) <span class="font-normal text-gray-400">(you)</span> @endif</p>
                        <p class="text-sm text-gray-400">{{ $regions[$other->region] ?? $other->region }}</p>
                        <p class="mt-2 text-sm text-gray-300">{{ $serviceNames[$other->id] }}</p>
                        @if ($other->is($member) && ! $choosing)
                            <p class="mt-3 flex gap-4 text-sm">
                                <button type="button" wire:click="edit" class="cursor-pointer underline hover:text-gray-300">Change</button>
                                <button type="button" wire:click="leave" wire:confirm="Leave this room? Your votes will be removed."
                                    class="cursor-pointer underline hover:text-gray-300">Leave</button>
                            </p>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($choosing)
        <form wire:submit="save" class="max-w-3xl space-y-6">
            <h2 class="text-2xl font-bold">{{ $member ? 'Change your details' : 'Join the room' }}</h2>

            <div>
                <label for="name" class="block text-sm text-gray-400">Your name</label>
                <input id="name" type="text" wire:model="name" maxlength="30" autocomplete="given-name"
                    class="mt-1 w-full max-w-64 rounded bg-gray-800 px-3 py-2 focus:outline-2 focus:outline-orange-400">
                @error('name') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="region" class="block text-sm text-gray-400">Country you're watching from</label>
                <x-region-select :regions="$regions" id="region" wire:model.live="region" class="mt-1" />
                @error('region') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <fieldset x-data="{ filter: '' }" wire:key="services-{{ $region }}">
                <legend class="text-sm text-gray-400">Services you can use</legend>
                <input type="search" x-model="filter" placeholder="Find a service" aria-label="Find a service"
                    class="mt-1 w-full max-w-64 rounded bg-gray-800 px-3 py-2 focus:outline-2 focus:outline-orange-400">
                <div class="mt-3 grid max-h-96 gap-2 overflow-y-auto sm:grid-cols-2 md:grid-cols-3">
                    @forelse ($available as $service)
                        <label wire:key="service-{{ $service->id }}" x-show="@js(mb_strtolower($service->name)).includes(filter.toLowerCase())"
                            class="flex cursor-pointer items-center gap-3 rounded bg-gray-800 p-2 has-checked:outline-2 has-checked:-outline-offset-2 has-checked:outline-orange-400">
                            <input type="checkbox" wire:model="services" value="{{ $service->id }}" class="accent-orange-400">
                            <x-service-logo :service="$service" />
                            <span class="text-sm">{{ $service->name }}</span>
                        </label>
                    @empty
                        <p>We don't have streaming data for this country.</p>
                    @endforelse
                </div>
                @error('services') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
                @error('services.*') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
            </fieldset>

            <div class="flex items-center gap-4">
                <x-button type="submit" wire:loading.attr="disabled" wire:target="save">{{ $member ? 'Save' : 'Join' }}</x-button>
                @if ($member)
                    <button type="button" wire:click="cancel" class="cursor-pointer underline hover:text-gray-300">Cancel</button>
                @endif
            </div>
        </form>
    @elseif ($matches === null)
        <p class="text-lg">You're the first one here. Movies show up as soon as someone else joins.</p>
    @else
        @if ($favorites->isNotEmpty())
            <section>
                <h2 class="text-lg font-bold tracking-wider text-orange-400 uppercase">Top picks</h2>
                <ol class="mt-4 max-w-2xl space-y-2">
                    @foreach ($favorites->take(5) as $movie)
                        <li wire:key="favorite-{{ $movie->id }}" class="flex flex-wrap items-baseline justify-between gap-x-4 rounded bg-gray-800 px-4 py-3">
                            <a href="{{ $movie->url() }}" class="font-bold hover:underline">{{ $movie->title }}</a>
                            <span class="text-sm text-gray-300">
                                {{ count($voters[$movie->id]) === $members->count() ? 'Everyone wants this' : implode(', ', $voters[$movie->id]) }}
                            </span>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif

        <section>
            <h2 class="text-lg font-bold tracking-wider text-orange-400 uppercase">Everyone can stream these</h2>

            @if ($matches['movies']->isEmpty())
                <p class="mt-4">{{ $matches['more'] ? 'Nothing in common so far. Look further, or add more services.' : 'Nothing in common. Try adding more services.' }}</p>
            @endif

            <div class="mt-6 grid grid-cols-2 gap-x-6 gap-y-10 md:grid-cols-3 lg:grid-cols-5">
                @foreach ($matches['movies'] as $movie)
                    @php($voted = in_array($movie->id, $member->votes->pluck('movie_id')->all()))
                    <div wire:key="movie-{{ $movie->id }}" class="flex flex-col">
                        <x-title-card :title="$movie" />
                        <button type="button" wire:click="vote({{ $movie->id }})" aria-pressed="{{ $voted ? 'true' : 'false' }}"
                            aria-label="Vote for {{ $movie->title }}"
                            class="mt-3 cursor-pointer rounded border border-gray-600 px-3 py-2 text-sm hover:border-orange-400 aria-pressed:border-orange-400 aria-pressed:bg-orange-400 aria-pressed:font-bold aria-pressed:text-gray-900">
                            {{ ($voted ? 'Voted' : 'Vote').(isset($voters[$movie->id]) ? ' ('.count($voters[$movie->id]).')' : '') }}
                        </button>
                    </div>
                @endforeach
            </div>

            @if ($matches['more'])
                <x-button type="button" wire:click="showMore" wire:loading.attr="disabled" wire:target="showMore" class="mt-10">Look for more</x-button>
            @endif
        </section>
    @endif

    <p class="text-sm text-gray-400">Streaming data from <a href="https://www.justwatch.com" class="underline hover:text-white">JustWatch</a>.</p>
</div>
