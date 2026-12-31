@props(['route', 'label'])

<li>
    <a href="{{ route("{$route}.index") }}" @if (request()->routeIs("{$route}.*")) aria-current="page" @endif
        class="text-gray-300 hover:text-white aria-[current=page]:text-orange-400">{{ $label }}</a>
</li>
