@props(['route', 'label'])

<li>
    <a href="{{ route("{$route}.index") }}" @if (request()->routeIs("{$route}.*")) aria-current="page" @endif
        class="block py-2.5 hover:text-gold aria-[current=page]:text-gold">{{ $label }}</a>
</li>
