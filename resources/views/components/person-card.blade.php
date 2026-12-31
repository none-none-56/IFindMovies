@props(['id', 'name', 'photo', 'detail'])

<a href="{{ route('actors.show', $id) }}" class="group block">
    <x-poster :src="$photo" :alt="$name" class="transition group-hover:opacity-75" />
    <p class="mt-2 group-hover:text-gray-300">{{ $name }}</p>
    <p class="text-sm text-gray-400">{{ $detail }}</p>
</a>
