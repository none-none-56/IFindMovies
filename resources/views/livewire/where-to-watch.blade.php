<section class="rounded-lg bg-white p-6 sm:p-10">
    <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
        <h2 class="font-display text-2xl font-semibold">Where to watch</h2>
        <x-region-select :regions="$regions" wire:model.live="region" aria-label="Country" />
    </div>

    <div class="mt-8 flex flex-wrap gap-x-16 gap-y-8" wire:loading.class="opacity-60">
        @foreach (['stream' => 'Stream', 'rent' => 'Rent', 'buy' => 'Buy'] as $kind => $label)
            @if ($offers[$kind] ?? [])
                <div>
                    <h3 class="text-soft">{{ $label }}</h3>
                    <ul class="mt-3 flex flex-wrap gap-x-6 gap-y-3">
                        @foreach ($offers[$kind] as $service)
                            <li class="flex items-center gap-2 font-medium"><x-service-logo :service="$service" /> {{ $service->name }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endforeach

        @if (! ($offers['stream'] ?? []) && ! ($offers['rent'] ?? []) && ! ($offers['buy'] ?? []))
            <p class="text-lg">Not available in {{ $regions[$region] ?? 'this country' }} right now.</p>
        @endif
    </div>

    @if ($reach)
        <div class="mt-10 border-t border-line pt-6">
            <h3 class="text-soft">Streams most widely on</h3>
            <ul class="mt-3 flex flex-wrap gap-x-8 gap-y-2">
                @foreach ($reach as $name => $countries)
                    <li><span class="font-semibold">{{ $name }}</span> in {{ $countries }} {{ Str::plural('country', $countries) }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($offers['link'] ?? null)
        <p class="mt-6"><a href="{{ $offers['link'] }}" class="font-semibold underline">See prices and links</a></p>
    @endif
</section>
