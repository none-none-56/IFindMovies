@props(['src', 'alt'])

@if ($src)
    <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" {{ $attributes->class('warm aspect-2/3 w-full bg-night object-cover') }}>
@else
    <div {{ $attributes->class('flex aspect-2/3 w-full items-center justify-center bg-night p-3 text-center text-dim') }}>
        {{ $alt ?: 'No image' }}
    </div>
@endif
