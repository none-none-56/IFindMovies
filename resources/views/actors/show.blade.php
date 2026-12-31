@extends('layouts.main')

@section('title', $person->name)

@section('content')
    <div class="container mx-auto flex flex-col gap-10 px-4 py-12 md:flex-row md:gap-16">
        <div class="w-64 shrink-0 md:w-80">
            <x-poster :src="$person->photo" :alt="$person->name" />
        </div>

        <div class="min-w-0 grow">
            <h1 class="text-4xl font-bold">{{ $person->name }}</h1>
            @if ($person->life)
                <p class="mt-3 text-sm text-gray-400">{{ $person->life }}</p>
            @endif
            <p class="mt-8 max-w-prose whitespace-pre-line text-gray-300">{{ $person->biography ?: 'No biography yet.' }}</p>
        </div>
    </div>

    @if ($person->knownFor)
        <div class="container mx-auto px-4 pb-12">
            <x-title-grid title="Known for" :titles="$person->knownFor" />
        </div>
    @endif

    @if ($person->credits)
        <section class="container mx-auto px-4 pb-12">
            <h2 class="text-lg font-bold tracking-wider text-orange-400 uppercase">All roles</h2>
            <ul class="mt-6 space-y-2">
                @foreach ($person->credits as $credit)
                    <li class="flex gap-4">
                        <span class="w-12 shrink-0 text-gray-400">{{ $credit['title']->releaseDate?->year ?? 'TBA' }}</span>
                        <span>
                            <a href="{{ $credit['title']->url() }}" class="hover:underline">{{ $credit['title']->title }}</a>
                            @if ($credit['character'])
                                <span class="text-gray-400">as {{ $credit['character'] }}</span>
                            @endif
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
@endsection
