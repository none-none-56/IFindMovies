@props(['score'])

@if ($score !== null)
    <span class="font-semibold text-ink" title="Average score on TMDB">{{ $score }}%</span>
@endif
