{{-- Native dialog, so Escape and focus are handled by the browser --}}
<dialog {{ $attributes->class('m-auto w-full max-w-5xl rounded-lg bg-white p-4 text-ink backdrop:bg-ink/80') }}
    @click.self="$el.close()">
    <form method="dialog" class="mb-3 text-right">
        <button class="cursor-pointer font-semibold hover:underline">Close</button>
    </form>
    {{ $slot }}
</dialog>
