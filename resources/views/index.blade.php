@extends('layouts.main')

@section('title', $heading)

@section('content')
    @php($lead = collect($sections)->first()->first(fn ($title) => $title->backdrop()))
    <div class="mx-auto max-w-7xl space-y-20 px-4 pt-6 sm:px-6">
        <h1 class="sr-only">{{ $heading }}</h1>

        @if ($lead)
            <section class="relative isolate grid items-center md:grid-cols-[2fr_3fr]">
                <div class="order-2 py-6 md:order-none md:pr-10">
                    <p class="text-soft">Most popular right now</p>
                    <h2 class="mt-2 font-display text-3xl leading-tight font-bold text-balance lg:text-5xl">{{ $lead->title }}</h2>
                    <p class="mt-5 line-clamp-4 max-w-prose text-pretty text-soft">{{ $lead->overview }}</p>
                    <a href="{{ $lead->url() }}" class="mt-6 inline-block rounded-full bg-ink px-7 py-3.5 font-semibold text-white hover:bg-ink/85">See where to watch</a>
                </div>
                <div class="relative">
                    <img src="{{ $lead->backdrop() }}" alt="" class="aspect-video w-full rounded-lg object-cover">
                    <div class="circle gel-2 absolute -bottom-10 -left-10 -z-10 w-2/5" aria-hidden="true" style="aspect-ratio: 1"></div>
                </div>
            </section>
        @endif

        @foreach ($sections as $name => $titles)
            <x-title-grid :title="$name" :titles="$lead ? $titles->reject(fn ($title) => $title->id === $lead->id)->take(18) : $titles" />
        @endforeach
    </div>
@endsection
