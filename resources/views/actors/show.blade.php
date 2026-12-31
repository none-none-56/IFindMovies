@extends('layouts.main')

@section('title', $person->name)

@section('content')
    <div class="mx-auto max-w-7xl space-y-20 px-4 pt-6 sm:px-6">
        <div class="grid gap-10 md:grid-cols-[20rem_1fr] md:gap-16">
            <div class="relative isolate w-64 md:w-full">
                @if ($person->photo)
                    <img src="{{ $person->photo }}" alt="{{ $person->name }}" class="aspect-square w-full rounded-full object-cover object-[50%_20%]">
                @else
                    <div class="aspect-square w-full rounded-full bg-line"></div>
                @endif
                <div class="circle gel-1 absolute -right-6 -bottom-6 -z-10 w-3/5" style="aspect-ratio: 1" aria-hidden="true"></div>
            </div>
            <div class="min-w-0 self-center">
                <h1 class="font-display text-4xl leading-tight font-bold lg:text-6xl">{{ $person->name }}</h1>
                @if ($person->life)
                    <p class="mt-4 text-soft">{{ $person->life }}</p>
                @endif
                <p class="mt-6 max-w-prose whitespace-pre-line">{{ $person->biography ?: 'No biography yet.' }}</p>
            </div>
        </div>

        @if ($person->knownFor)
            <x-title-grid title="Known for" :titles="$person->knownFor" />
        @endif

        @if ($person->credits)
            <section>
                <h2 class="font-display text-2xl font-semibold">All roles</h2>
                <ul class="mt-6 max-w-3xl divide-y divide-line">
                    @foreach ($person->credits as $credit)
                        <li class="flex gap-6 py-3">
                            <span class="w-10 shrink-0 text-soft tabular-nums">{{ $credit['title']->releaseDate?->year ?? 'TBA' }}</span>
                            <span>
                                <a href="{{ $credit['title']->url() }}" class="font-semibold hover:underline">{{ $credit['title']->title }}</a>
                                @if ($credit['character'])
                                    <span class="text-soft">as {{ $credit['character'] }}</span>
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
@endsection
