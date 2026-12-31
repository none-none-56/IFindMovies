<section class="border-b border-gray-800">
    <div class="container mx-auto px-4 py-12">
        <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
            <h2 class="text-3xl font-bold">Where to watch</h2>
            <x-region-select :regions="$regions" wire:model.live="region" aria-label="Country" />
        </div>

        <div class="mt-6 space-y-5" wire:loading.class="opacity-60">
            @foreach (['stream' => 'Stream', 'rent' => 'Rent', 'buy' => 'Buy'] as $kind => $label)
                @if ($offers[$kind] ?? [])
                    <div>
                        <h3 class="text-sm text-gray-400">{{ $label }}</h3>
                        <ul class="mt-2 flex flex-wrap gap-x-6 gap-y-3">
                            @foreach ($offers[$kind] as $service)
                                <li class="flex items-center gap-2"><x-service-logo :service="$service" /> {{ $service->name }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach

            @if (! ($offers['stream'] ?? []) && ! ($offers['rent'] ?? []) && ! ($offers['buy'] ?? []))
                <p>Not available in {{ $regions[$region] ?? 'this country' }} right now.</p>
            @endif
        </div>

        <p class="mt-6 text-sm text-gray-400">
            Streaming data from <a href="https://www.justwatch.com" class="underline hover:text-white">JustWatch</a>.
            @if ($offers['link'] ?? null)
                <a href="{{ $offers['link'] }}" class="underline hover:text-white">See all options</a>
            @endif
        </p>
    </div>
</section>
