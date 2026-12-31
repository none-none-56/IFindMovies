@extends('layouts.main')

@section('title', $heading)

@section('content')
    <div class="container mx-auto space-y-16 px-4 py-12">
        <h1 class="sr-only">{{ $heading }}</h1>
        @foreach ($sections as $name => $titles)
            <x-title-grid :title="$name" :titles="$titles" />
        @endforeach
    </div>
@endsection
