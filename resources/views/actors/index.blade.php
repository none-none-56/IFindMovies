@extends('layouts.main')

@section('title', 'Actors')

@section('content')
    <div class="container mx-auto px-4 py-12">
        <h1 class="text-lg font-bold tracking-wider text-orange-400 uppercase">Popular actors</h1>
        <div class="mt-6 grid grid-cols-2 gap-x-6 gap-y-10 md:grid-cols-3 lg:grid-cols-5">
            @foreach ($people as $person)
                <x-person-card :id="$person->id" :name="$person->name" :photo="$person->photo" :detail="implode(', ', $person->knownFor)" />
            @endforeach
        </div>
    </div>
@endsection
