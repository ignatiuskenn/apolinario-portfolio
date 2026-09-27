@php
    $photos = [
        'images/gallery/1.jpg',
        'images/gallery/2.jpg',
        'images/gallery/3.jpg',
        'images/gallery/4.jpg',
        'images/gallery/5.jpg',
        'images/gallery/6.jpg',
    ];
@endphp

<x-card id="gallery" title="Gallery" class="reveal lg:col-span-3">
    <div class="group relative overflow-hidden">
        <div class="flex w-max animate-[scroll_60s_linear_infinite] gap-4 group-hover:[animation-play-state:paused]">
            {{-- first set --}}
            @foreach ($photos as $photo)
                <img src="{{ asset($photo) }}" alt="Photo of Kenn Ignatius P. Apolinario"
                     class="h-36 w-48 shrink-0 rounded-lg object-cover shadow-sm ring-1 ring-slate-200 grayscale transition duration-500 hover:grayscale-0 dark:ring-slate-700">
            @endforeach

            {{-- duplicate set, so the loop is seamless --}}
            @foreach ($photos as $photo)
                <img src="{{ asset($photo) }}" alt="Photo of Kenn Ignatius P. Apolinario"
                     class="h-36 w-48 shrink-0 rounded-lg object-cover shadow-sm ring-1 ring-slate-200 grayscale transition duration-500 hover:grayscale-0 dark:ring-slate-700">
            @endforeach
        </div>
    </div>
</x-card>