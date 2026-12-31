@extends('layouts.main')

@section('title', 'Actors')

@section('content')
    <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6">
        <h1 class="font-display text-3xl font-bold lg:text-5xl">Popular actors</h1>
        <div class="mt-10 grid grid-cols-2 gap-x-8 gap-y-10 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
            @foreach ($people as $person)
                <x-person-card :id="$person->id" :name="$person->name" :photo="$person->photo" :detail="implode(', ', $person->knownFor)" />
            @endforeach
        </div>
    </div>
@endsection
