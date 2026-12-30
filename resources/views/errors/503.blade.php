@extends('layouts.main')

@section('title', "Movies are unavailable")

@section('content')
    <div class="container mx-auto px-4 py-24 text-center">
        <h1 class="text-3xl font-bold">Movies are unavailable</h1>
        <p class="mt-4 text-gray-300">We can't load movie data right now. Try again in a minute.</p>
        <a href="{{ route('movies.index') }}" class="mt-8 inline-block text-orange-400 underline">Back to movies</a>
    </div>
@endsection
