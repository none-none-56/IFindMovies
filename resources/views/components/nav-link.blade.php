@props(['route', 'label'])

<li>
    <a href="{{ route("{$route}.index") }}" @if (request()->routeIs("{$route}.*")) aria-current="page" @endif
        class="border-b-2 border-transparent py-1 font-medium hover:border-ink aria-[current=page]:border-ink">{{ $label }}</a>
</li>
