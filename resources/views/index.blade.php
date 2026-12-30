@extends('layouts.main')

@section('content')
    <div class="container mx-auto space-y-16 px-4 py-12">
        <x-movie-grid title="Popular movies" :movies="$popular" />
        <x-movie-grid title="Now playing" :movies="$nowPlaying" />
    </div>
@endsection
