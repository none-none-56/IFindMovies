@extends('layouts.main')

@section('title', $movie->title)

@section('content')
    <section class="border-b border-gray-800">
        <div class="container mx-auto flex flex-col gap-10 px-4 py-12 md:flex-row md:gap-16">
            <div class="w-64 shrink-0 md:w-80">
                <x-poster :src="$movie->poster" :alt="$movie->title" />
            </div>

            <div>
                <h1 class="text-4xl font-bold">{{ $movie->title }}</h1>
                <p class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-400">
                    <x-score :score="$movie->score" />
                    @if ($movie->releaseDate)
                        <span>{{ $movie->releaseDate->format('M d, Y') }}</span>
                    @endif
                    @if ($movie->runtime)
                        <span>{{ $movie->runtime }} min</span>
                    @endif
                    <span>{{ implode(', ', $movie->genres) }}</span>
                </p>

                <p class="mt-8 max-w-prose text-gray-300">{{ $movie->overview }}</p>

                @if ($movie->crew)
                    <dl class="mt-10 flex flex-wrap gap-x-12 gap-y-4">
                        @foreach ($movie->crew as $person)
                            <div>
                                <dt>{{ $person['name'] }}</dt>
                                <dd class="text-sm text-gray-400">{{ $person['job'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif

                @if ($movie->trailer)
                    <div x-data="{ src: null }" class="mt-10">
                        <button type="button" @click="src = @js($movie->trailer); $refs.trailer.showModal()"
                            class="cursor-pointer rounded bg-orange-400 px-5 py-3 font-bold text-gray-900 hover:bg-orange-300">
                            Play trailer
                        </button>

                        <x-dialog x-ref="trailer" @close="src = null">
                            <template x-if="src">
                                <iframe :src="src" title="Trailer for {{ $movie->title }}" class="aspect-video w-full"
                                    allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
                            </template>
                        </x-dialog>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($movie->cast)
        <section class="border-b border-gray-800">
            <div class="container mx-auto px-4 py-12">
                <h2 class="text-3xl font-bold">Cast</h2>
                <div class="mt-6 grid grid-cols-2 gap-x-6 gap-y-8 md:grid-cols-3 lg:grid-cols-5">
                    @foreach ($movie->cast as $person)
                        <div>
                            <x-poster :src="$person['photo']" :alt="$person['name']" />
                            <p class="mt-2">{{ $person['name'] }}</p>
                            <p class="text-sm text-gray-400">{{ $person['character'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($movie->images)
        <section x-data="{ image: null }">
            <div class="container mx-auto px-4 py-12">
                <h2 class="text-3xl font-bold">Images</h2>
                <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($movie->images as $image)
                        <button type="button" class="cursor-pointer hover:opacity-75"
                            @click="image = @js($image['full']); $refs.viewer.showModal()">
                            <img src="{{ $image['thumb'] }}" alt="Open image {{ $loop->iteration }} from {{ $movie->title }}"
                                loading="lazy" class="aspect-video w-full rounded bg-gray-800 object-cover">
                        </button>
                    @endforeach
                </div>
            </div>

            <x-dialog x-ref="viewer" @close="image = null">
                <template x-if="image">
                    <img :src="image" alt="Image from {{ $movie->title }}" class="w-full">
                </template>
            </x-dialog>
        </section>
    @endif
@endsection
