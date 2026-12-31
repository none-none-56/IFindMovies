@extends('layouts.main')

@section('title', $title->title)

@section('content')
    <x-film :src="$title->backdrop" class="flex min-h-[min(46rem,82vh)] flex-col items-center justify-end gap-6 px-4 pt-56 pb-10 text-center">
        <x-headline :text="$title->title" />
        <p class="subtitle flex flex-wrap justify-center gap-x-6 text-xl">
            <x-score :score="$title->score" />
            @if ($title->releaseDate)
                <span>{{ $title->releaseDate->format('M d, Y') }}</span>
            @endif
            @if ($title->length)
                <span>{{ $title->length }}</span>
            @endif
            <span>{{ implode(', ', $title->genres) }}</span>
        </p>
    </x-film>

    <div class="space-y-24 px-4 pt-10 sm:px-14">
        <section class="grid items-start gap-12 lg:grid-cols-[2fr_1fr]">
            <div>
                <p class="max-w-prose text-xl leading-relaxed text-pretty">{{ $title->overview ?: 'No description yet.' }}</p>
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

            @if ($title->crew)
                <x-credits>
                    @foreach ($title->crew as $person)
                        <dt>{{ $person['job'] }}</dt>
                        <dd>{{ $person['name'] }}</dd>
                    @endforeach
                </x-credits>
            @endif
        </section>

        <livewire:where-to-watch :type="$title->type" :id="$title->id" />

        @if ($title->cast)
            <section>
                <h2 class="text-2xl text-light">Cast</h2>
                <div class="mt-6 grid grid-cols-2 gap-x-5 gap-y-9 sm:grid-cols-3 lg:grid-cols-5">
                    @foreach ($title->cast as $person)
                        <x-person-card :id="$person['id']" :name="$person['name']" :photo="$person['photo']" :detail="$person['character']" />
                    @endforeach
                </div>
            </section>
        @endif

        @if ($title->images)
            <section x-data="{ image: null }" class="-mx-4 sm:-mx-14">
                <h2 class="px-4 text-2xl text-light sm:px-14">Images</h2>
                <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($title->images as $image)
                        <button type="button" class="cursor-pointer" @click="image = @js($image['full']); $refs.viewer.showModal()">
                            <img src="{{ $image['thumb'] }}" alt="Open image {{ $loop->iteration }} from {{ $title->title }}"
                                loading="lazy" class="warm aspect-video w-full bg-night object-cover">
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
