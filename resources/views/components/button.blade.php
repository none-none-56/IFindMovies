@props(['quiet' => false])

<button {{ $attributes->class([
    'min-h-12 cursor-pointer disabled:opacity-60',
    'bg-gold px-8 py-3.5 text-xl font-medium text-black hover:bg-light' => ! $quiet,
    'text-lg text-gold hover:text-light' => $quiet,
]) }}>
    {{ $slot }}
</button>
