@extends('layouts.main')

@section('title', 'Watch together')

@section('content')
    <div class="container mx-auto max-w-2xl px-4 py-16">
        <h1 class="text-4xl font-bold">What can we all watch?</h1>
        <p class="mt-6 text-lg text-gray-300">
            Every country gets different movies, even on the same service. Open a room, send the link to your friends,
            and see only the movies all of you can stream.
        </p>
        <form method="POST" action="{{ route('rooms.store') }}" class="mt-8">
            @csrf
            <x-button>Open a room</x-button>
        </form>
        <p class="mt-4 text-sm text-gray-400">
            No account needed. Rooms are deleted after {{ App\Models\Room::DAYS }} days.
        </p>
    </div>
@endsection
