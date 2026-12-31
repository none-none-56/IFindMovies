{{-- Native dialog, so Escape and focus are handled by the browser --}}
<dialog {{ $attributes->class('m-auto w-full max-w-6xl bg-black text-cream backdrop:bg-black/90') }}
    @click.self="$el.close()">
    <form method="dialog" class="text-right">
        <button class="min-h-12 cursor-pointer px-4 text-gold hover:text-light">Close</button>
    </form>
    {{ $slot }}
</dialog>
