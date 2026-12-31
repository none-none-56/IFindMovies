@props(['regions'])

<select {{ $attributes->class('w-full max-w-64 rounded bg-gray-800 px-3 py-2 focus:outline-2 focus:outline-orange-400') }}>
    @foreach ($regions as $code => $name)
        <option value="{{ $code }}">{{ $name }}</option>
    @endforeach
</select>
