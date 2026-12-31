@extends('layouts.main')

@section('title', $heading)

@section('content')
    @php($lead = collect($sections)->first()->first(fn ($title) => $title->backdrop()))

    <h1 class="sr-only">{{ $heading }}</h1>

    @if ($lead)
        <x-film :src="$lead->backdrop()" class="flex min-h-[min(44rem,80vh)] flex-col items-center justify-end gap-6 px-4 pt-56 pb-12 text-center">
            <x-headline as="h2" :text="$lead->title" />
            <p class="subtitle line-clamp-3 max-w-3xl text-xl leading-relaxed text-balance">{{ $lead->overview }}</p>
            <a href="{{ $lead->url() }}" class="bg-gold px-8 py-3.5 text-xl font-medium text-black hover:bg-light">See where to watch</a>
        </x-film>
    @endif

    <div class="space-y-20 px-4 pt-16 sm:px-14">
        @foreach ($sections as $name => $titles)
            <x-title-grid :title="$name" :titles="$lead ? $titles->reject(fn ($title) => $title->id === $lead->id)->take(18) : $titles" />
        @endforeach
    </div>
@endsection
