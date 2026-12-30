@extends('layouts.main')

@section('title', "Page not found")

@section('content')
    <div class="container mx-auto px-4 py-24 text-center">
        <h1 class="text-3xl font-bold">Page not found</h1>
        <p class="mt-4 text-gray-300">We couldn't find that page or movie.</p>
        <a href="{{ route('movies.index') }}" class="mt-8 inline-block text-orange-400 underline">Back to movies</a>
    </div>
@endsection
