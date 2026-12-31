@extends('layouts.main')

@section('title', "Page not found")

@section('content')
    <x-film class="flex min-h-[min(46rem,82vh)] flex-col items-center justify-end gap-6 px-4 pt-56 pb-12 text-center">
        <x-headline text="Page not found" />
        <p class="subtitle text-xl">We couldn't find that page or movie.</p>
        <a href="{{ route('home') }}" class="py-2 text-lg hover:text-gold">Back to the start</a>
    </x-film>
@endsection
