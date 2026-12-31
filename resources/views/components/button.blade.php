@props(['quiet' => false])

<button {{ $attributes->class([
    'cursor-pointer rounded-full font-semibold disabled:opacity-60',
    'px-7 py-3.5' => ! str_contains($attributes->get('class', ''), 'px-'),
    'bg-ink text-white hover:bg-ink/85' => ! $quiet,
    'border-2 border-ink hover:bg-ink hover:text-white' => $quiet,
]) }}>
    {{ $slot }}
</button>
