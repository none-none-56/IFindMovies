@props(['title', 'titles'])

<section>
    <h2 class="text-lg font-bold tracking-wider text-orange-400 uppercase">{{ $title }}</h2>

    <div class="mt-6 grid grid-cols-2 gap-x-6 gap-y-10 md:grid-cols-3 lg:grid-cols-5">
        @foreach ($titles as $item)
            <x-title-card :title="$item" />
        @endforeach
    </div>
</section>
