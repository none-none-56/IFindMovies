@extends('layouts.main')

@section('title', $title->title)

@section('content')
    <div class="mx-auto max-w-7xl space-y-20 px-4 sm:px-6">
        <section class="grid items-center gap-10 pt-6 lg:grid-cols-[1fr_1fr]">
            <div class="order-2 lg:order-none">
                <h1 class="font-display text-4xl leading-tight font-bold text-balance lg:text-6xl">{{ $title->title }}</h1>
                <p class="mt-5 flex flex-wrap gap-x-5 gap-y-1 text-soft">
                    <x-score :score="$title->score" />
                    @if ($title->releaseDate)
                        <span>{{ $title->releaseDate->format('M d, Y') }}</span>
                    @endif
                    @if ($title->length)
                        <span>{{ $title->length }}</span>
                    @endif
                    <span>{{ implode(', ', $title->genres) }}</span>
                </p>
                <p class="mt-6 max-w-prose text-lg text-pretty">{{ $title->overview }}</p>

                @if ($title->crew)
                    <dl class="mt-8 flex flex-wrap gap-x-10 gap-y-4">
                        @foreach ($title->crew as $person)
                            <div>
                                <dt class="font-semibold">{{ $person['name'] }}</dt>
                                <dd class="text-sm text-soft">{{ $person['job'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif

                @if ($title->trailer)
                    <div x-data="{ src: null }" class="mt-8">
                        <x-button type="button" @click="src = {{ Js::from($title->trailer) }}; $refs.trailer.showModal()">Play trailer</x-button>

                        <x-dialog x-ref="trailer" @close="src = null">
                            <template x-if="src">
                                <iframe :src="src" title="Trailer for {{ $title->title }}" class="aspect-video w-full"
                                    allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
                            </template>
                        </x-dialog>
                    </div>
                @endif
            </div>

            <div class="relative isolate mx-auto w-full max-w-md lg:max-w-none">
                @if ($title->backdrop)
                    <img src="{{ $title->backdrop }}" alt="" class="ml-auto aspect-square w-11/12 rounded-full object-cover lg:-mr-24 lg:w-full lg:max-w-none">
                @else
                    <div class="circle gel-1 ml-auto w-11/12" style="aspect-ratio: 1" aria-hidden="true"></div>
                @endif
                <div class="circle gel-0 absolute -bottom-4 -left-4 w-1/2" style="aspect-ratio: 1" aria-hidden="true"></div>
                <x-poster :src="$title->poster" :alt="$title->title" class="absolute bottom-4 left-6 max-w-[36%]" />
            </div>
        </section>

        <livewire:where-to-watch :type="$title->type" :id="$title->id" />

        @if ($title->cast)
            <section>
                <h2 class="font-display text-2xl font-semibold">Cast</h2>
                <div class="mt-6 grid grid-cols-2 gap-x-8 gap-y-9 sm:grid-cols-3 lg:grid-cols-5">
                    @foreach ($title->cast as $person)
                        <x-person-card :id="$person['id']" :name="$person['name']" :photo="$person['photo']" :detail="$person['character']" />
                    @endforeach
                </div>
            </section>
        @endif

        @if ($title->images)
            <section x-data="{ image: null }">
                <h2 class="font-display text-2xl font-semibold">Images</h2>
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($title->images as $image)
                        <button type="button" class="cursor-pointer" @click="image = @js($image['full']); $refs.viewer.showModal()">
                            <img src="{{ $image['thumb'] }}" alt="Open image {{ $loop->iteration }} from {{ $title->title }}"
                                loading="lazy" class="aspect-video w-full rounded-lg bg-line object-cover">
                        </button>
                    @endforeach
                </div>

                <x-dialog x-ref="viewer" @close="image = null">
                    <template x-if="image">
                        <img :src="image" alt="Image from {{ $title->title }}" class="w-full">
                    </template>
                </x-dialog>
            </section>
        @endif
    </div>
@endsection
