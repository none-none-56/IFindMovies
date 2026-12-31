@extends('layouts.main')

@section('title', "Movies are unavailable")

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-24 text-center">
        <h1 class="font-display text-4xl font-bold">Movies are unavailable</h1>
        <p class="mt-4 text-lg text-soft">We can't load movie data right now. Try again in a minute.</p>
        <a href="{{ route('home') }}" class="mt-8 inline-block font-semibold underline">Back to the start</a>
    </div>
@endsection
