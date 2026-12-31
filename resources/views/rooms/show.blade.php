@extends('layouts.main')

@section('title', 'Watch together')
@section('head')
    <meta name="robots" content="noindex">
@endsection

@section('content')
    <livewire:watch-room :room="$room" />
@endsection
