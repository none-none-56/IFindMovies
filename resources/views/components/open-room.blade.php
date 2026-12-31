@props(['label' => 'Open a room', 'quiet' => false])

<form method="POST" action="{{ route('rooms.store') }}">
    @csrf
    <x-button :quiet="$quiet" {{ $attributes }}>{{ $label }}</x-button>
</form>
