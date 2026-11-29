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

<section id="gallery" class="reveal scroll-mt-24">
    <div class="flex flex-wrap items-baseline justify-between gap-2">
        <h2 class="font-pixel text-sm text-[var(--ink-muted)]">07 / gallery</h2>

        {{-- R-39: Visible pause/play control for continuous motion --}}
        <button type="button"
                id="gallery-toggle"
                aria-pressed="false"
                class="inline-flex min-h-[34px] items-center rounded-md border border-[var(--border)] bg-[var(--surface)] px-2.5 py-1 font-mono text-[11px] text-[var(--ink-muted)] transition-colors hover:border-[var(--border-strong)] hover:text-[var(--ink)]">
            Pause reel
        </button>
    </div>

    <div class="gallery-viewport relative mt-5 overflow-hidden rounded-xl border border-[var(--border)] bg-[var(--surface)] p-3">
        <div id="gallery-track" class="gallery-track flex w-max gap-3">
            @foreach ($photos as $index => $photo)
                <img src="{{ asset($photo) }}"
                     alt="Gallery snapshot {{ $index + 1 }} of Kenn Ignatius P. Apolinario"
                     width="208"
                     height="144"
                     loading="lazy"
                     decoding="async"
                     class="h-36 w-52 shrink-0 rounded-lg border border-[var(--border)] object-cover grayscale transition duration-500 hover:grayscale-0">
            @endforeach

            {{-- Duplicate set for seamless marquee loop --}}
            @foreach ($photos as $photo)
                <img src="{{ asset($photo) }}"
                     alt=""
                     aria-hidden="true"
                     width="208"
                     height="144"
                     loading="lazy"
                     decoding="async"
                     class="h-36 w-52 shrink-0 rounded-lg border border-[var(--border)] object-cover grayscale transition duration-500 hover:grayscale-0">
            @endforeach
        </div>
    </div>
</section>
