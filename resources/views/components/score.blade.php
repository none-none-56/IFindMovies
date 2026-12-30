@props(['score'])

@if ($score !== null)
    <span class="flex items-center gap-1">
        <svg class="size-4 fill-amber-400" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.9L12 17.8l-6.2 3.3L7 14.2 2 9.3l6.9-1z"/></svg>
        {{ $score }}%
    </span>
@endif
