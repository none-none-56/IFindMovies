@props(['text', 'as' => 'h1'])

{{-- Long titles get smaller type so they still fit the frame --}}
<{{ $as }} {{ $attributes->class(['title-card', mb_strlen($text) > 26 ? 'text-3xl sm:text-4xl lg:text-5xl' : 'text-4xl sm:text-6xl lg:text-7xl']) }}>{{ $text }}</{{ $as }}>
