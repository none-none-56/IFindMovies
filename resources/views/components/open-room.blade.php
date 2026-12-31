@props(['label' => 'Open a room'])

<form method="POST" action="{{ route('rooms.store') }}">
    @csrf
    <x-button {{ $attributes }}>{{ $label }}</x-button>
</form>
