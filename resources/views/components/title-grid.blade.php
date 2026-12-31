@props(['title', 'titles'])

<section>
    <h2 class="font-display text-2xl font-semibold">{{ $title }}</h2>
    <div class="mt-6 grid grid-cols-2 gap-x-5 gap-y-9 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
        @foreach ($titles as $item)
            <x-title-card :title="$item" />
        @endforeach
    </div>
</section>
