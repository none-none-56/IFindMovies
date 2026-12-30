{{-- Native dialog, so Escape and focus are handled by the browser --}}
<dialog {{ $attributes->class('m-auto w-full max-w-5xl rounded bg-gray-900 p-4 text-white backdrop:bg-black/70') }}
    @click.self="$el.close()">
    <form method="dialog" class="mb-2 text-right">
        <button aria-label="Close" class="cursor-pointer px-2 text-3xl leading-none hover:text-gray-300">&times;</button>
    </form>
    {{ $slot }}
</dialog>
