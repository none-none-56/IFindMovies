@props(['regions'])

<x-select {{ $attributes }}>
    @foreach ($regions as $code => $name)
        <option value="{{ $code }}">{{ $name }}</option>
    @endforeach
</x-select>
