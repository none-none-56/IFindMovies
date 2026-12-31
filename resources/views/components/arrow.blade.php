@props(['direction', 'label'])

<button type="button" aria-label="{{ $label }}" {{ $attributes->class('flex size-12 cursor-pointer items-center justify-center text-gold hover:text-light') }}>
    <svg aria-hidden="true" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="{{ $direction === 'left' ? 'M15 4l-8 8 8 8' : 'M9 4l8 8-8 8' }}" />
    </svg>
</button>
