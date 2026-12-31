@extends('layouts.main')

@section('title', 'Actors')

@section('content')
    <div class="px-4 pt-12 sm:px-14">
        <x-headline text="Popular actors" class="text-center" />
        <div class="mt-14 grid grid-cols-2 gap-x-5 gap-y-10 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
            @foreach ($people as $person)
                <x-person-card :id="$person->id" :name="$person->name" :photo="$person->photo" :detail="implode(', ', $person->knownFor)" />
            @endforeach
        </div>
    </div>
@endsection
