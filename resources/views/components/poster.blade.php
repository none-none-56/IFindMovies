@props(['src', 'alt'])

@if ($src)
    <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" {{ $attributes->class('aspect-2/3 w-full rounded-lg bg-line object-cover') }}>
@else
    <div {{ $attributes->class('flex aspect-2/3 w-full items-center justify-center rounded-lg bg-line p-2 text-center text-sm font-medium text-soft') }}>
        {{ $alt ?: 'No image' }}
    </div>
@endif
