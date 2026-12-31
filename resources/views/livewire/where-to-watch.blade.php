<section class="border-y border-line py-10">
    <div class="flex flex-wrap items-baseline gap-x-3 text-2xl text-light">
        <h2>Where to watch in</h2>
        <select class="blank text-gold" wire:model.live="region" aria-label="Country">
            @foreach ($regions as $code => $name)
                <option value="{{ $code }}">{{ $name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mt-8 flex flex-wrap gap-x-20 gap-y-8 text-lg" wire:loading.class="opacity-60">
        @foreach (['stream' => 'Stream', 'rent' => 'Rent', 'buy' => 'Buy'] as $kind => $label)
            @if ($offers[$kind] ?? [])
                <div>
                    <h3 class="text-dim">{{ $label }}</h3>
                    <ul class="mt-3 flex flex-wrap gap-x-7 gap-y-3">
                        @foreach ($offers[$kind] as $service)
                            <li class="flex items-center gap-2.5 text-light"><x-service-logo :service="$service" /> {{ $service->name }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endforeach

        @if (! ($offers['stream'] ?? []) && ! ($offers['rent'] ?? []) && ! ($offers['buy'] ?? []))
            <p class="text-xl">Not available in {{ $regions[$region] ?? 'this country' }} right now.</p>
        @endif
    </div>

    @if ($reach)
        <p class="mt-10 text-lg text-dim">
            Streams most widely on
            @foreach ($reach as $name => $countries)
                <span class="text-light">{{ $name }}</span> in {{ $countries }} {{ Str::plural('country', $countries) }}{{ $loop->last ? '.' : ',' }}
            @endforeach
        </p>
    @endif

    @if ($offers['link'] ?? null)
        <p class="mt-4 text-lg"><a href="{{ $offers['link'] }}" class="text-gold hover:text-light">See prices and links</a></p>
    @endif
</section>
