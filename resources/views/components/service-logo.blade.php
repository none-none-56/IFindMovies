@props(['service'])

@if ($service->logo)
    <img src="{{ $service->logo }}" alt="" class="size-8 shrink-0 rounded">
@endif
