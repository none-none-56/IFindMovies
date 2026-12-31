{{-- Laid out like the end credits: the role on the left of the middle, the name on the right --}}
<dl {{ $attributes->class('grid grid-cols-[auto_auto] justify-center gap-x-5 gap-y-1.5 text-lg [&>dd]:text-left [&>dd]:text-light [&>dt]:text-right [&>dt]:text-dim') }}>
    {{ $slot }}
</dl>
