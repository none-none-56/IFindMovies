@props(['id', 'name', 'photo', 'detail'])

<a href="{{ route('actors.show', $id) }}" class="group block">
    @if ($photo)
        <img src="{{ $photo }}" alt="" loading="lazy" class="warm aspect-4/5 w-full bg-night object-cover object-[50%_20%]">
    @else
        <span aria-hidden="true" class="flex aspect-4/5 w-full items-center justify-center bg-night text-5xl font-light text-dim">{{ mb_substr($name, 0, 1) }}</span>
    @endif
    <span class="mt-3 block text-lg leading-snug text-light group-hover:text-gold">{{ $name }}</span>
    <span class="block text-dim">{{ $detail }}</span>
</a>
