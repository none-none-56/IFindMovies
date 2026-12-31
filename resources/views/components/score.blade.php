@props(['score'])

@if ($score !== null)
    <span title="Average score on TMDB">{{ $score }}%</span>
@endif
