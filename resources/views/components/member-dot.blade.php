@props(['member'])

<span title="{{ $member->name }}" {{ $attributes->class("gel-{$member->color} inline-flex size-7 items-center justify-center rounded-full bg-(--gel) text-xs font-bold") }}>
    <span aria-hidden="true">{{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}</span>
    <span class="sr-only">{{ $member->name }}</span>
</span>
