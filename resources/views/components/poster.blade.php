@props(['src', 'alt'])

@if ($src)
    <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" {{ $attributes->class('aspect-2/3 w-full rounded bg-gray-800 object-cover') }}>
@else
    <div {{ $attributes->class('flex aspect-2/3 w-full items-center justify-center rounded bg-gray-800 text-sm text-gray-400') }}>
        No image
    </div>
@endif
