@extends('layouts.main')

@section('title', $person->name)

@section('content')
    <div class="space-y-24 px-4 pt-8 sm:px-14">
        <div class="grid items-center gap-10 md:grid-cols-[22rem_1fr] md:gap-16">
            @if ($person->photo)
                <img src="{{ $person->photo }}" alt="{{ $person->name }}" class="warm aspect-4/5 w-full max-w-88 object-cover object-[50%_20%]">
            @else
                <div class="aspect-4/5 w-full max-w-88 bg-night"></div>
            @endif
            <div class="min-w-0">
                <x-headline :text="$person->name" />
                @if ($person->life)
                    <p class="subtitle mt-5 text-xl">{{ $person->life }}</p>
                @endif
                <p class="mt-7 max-w-prose text-lg leading-relaxed whitespace-pre-line">{{ $person->biography ?: 'No biography yet.' }}</p>
            </div>
        </div>

        @if ($person->knownFor)
            <x-title-grid title="Known for" :titles="$person->knownFor" />
        @endif

        @if ($person->credits)
            <section>
                <h2 class="text-center text-2xl text-light">All roles</h2>
                <ul class="mt-8 space-y-1.5 text-lg">
                    @foreach ($person->credits as $credit)
                        <li class="grid grid-cols-[1fr_1.6fr] gap-x-5">
                            <span class="text-right text-dim tabular-nums">{{ $credit['title']->releaseDate?->year ?? 'TBA' }}</span>
                            <span>
                                <a href="{{ $credit['title']->url() }}" class="text-light hover:text-gold">{{ $credit['title']->title }}</a>
                                @if ($credit['character'])
                                    <span class="text-dim">as {{ $credit['character'] }}</span>
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
@endsection
