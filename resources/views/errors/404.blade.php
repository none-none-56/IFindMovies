@extends('layouts.main')

@section('title', "Page not found")

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-24 text-center">
        <h1 class="font-display text-4xl font-bold">Page not found</h1>
        <p class="mt-4 text-lg text-soft">We couldn't find that page or movie.</p>
        <a href="{{ route('home') }}" class="mt-8 inline-block font-semibold underline">Back to the start</a>
    </div>
@endsection
