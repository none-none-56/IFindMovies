@extends('layouts.main')

@section('title', "Movies are unavailable")

@section('content')
    <x-film class="flex min-h-[min(46rem,82vh)] flex-col items-center justify-end gap-6 px-4 pt-56 pb-12 text-center">
        <x-headline text="Movies are unavailable" />
        <p class="subtitle text-xl">We can't load movie data right now. Try again in a minute.</p>
        <a href="{{ route('home') }}" class="py-2 text-lg hover:text-gold">Back to the start</a>
    </x-film>
@endsection
