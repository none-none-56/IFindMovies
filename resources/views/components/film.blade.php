@props(['src' => null])

{{-- Without a still, use our own picture --}}
<div {{ $attributes->class(['film', 'film-plain' => ! $src]) }}>
    <img src="{{ $src ?? '/img/home.webp' }}" alt="" draggable="false">
    @if ($src)
        <img src="{{ $src }}" alt="" class="film-soft" draggable="false">
    @endif
    {{ $slot }}
</div>
