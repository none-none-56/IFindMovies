@props(['id', 'name', 'photo', 'detail'])

<a href="{{ route('actors.show', $id) }}" class="group block text-center">
    @if ($photo)
        <img src="{{ $photo }}" alt="" loading="lazy" class="aspect-square w-full rounded-full bg-line object-cover object-[50%_20%]">
    @else
        <span aria-hidden="true" class="flex aspect-square w-full items-center justify-center rounded-full bg-line font-display text-4xl font-semibold text-soft">{{ mb_substr($name, 0, 1) }}</span>
    @endif
    <span class="mt-3 block font-semibold group-hover:underline">{{ $name }}</span>
    <span class="block text-sm text-soft">{{ $detail }}</span>
</a>
