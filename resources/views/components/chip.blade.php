@props(['on' => false])

<button type="button" aria-pressed="{{ $on ? 'true' : 'false' }}"
    {{ $attributes->class('cursor-pointer rounded-full border-2 border-line bg-white px-4 py-1.5 text-sm font-medium hover:border-ink aria-pressed:border-ink aria-pressed:bg-sun') }}>
    {{ $slot }}
</button>
