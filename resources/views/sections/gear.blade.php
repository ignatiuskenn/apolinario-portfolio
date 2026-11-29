@php
    $gear = [
        ['name' => 'Acer Nitro V15 R7ZB', 'spec' => 'R5 6600H · RTX 3050 · 16GB', 'image' => 'images/gear/laptop.jpg'],
        ['name' => 'Skyworth H24G30F',    'spec' => '24-inch 1080p IPS',          'image' => 'images/gear/monitor.png'],
        ['name' => 'ZI YOULANG K3',       'spec' => 'Mechanical Keyboard',        'image' => 'images/gear/keyboard.jpg'],
        ['name' => 'Gaming Mouse',        'spec' => 'Silent Ergonomic Mouse',     'image' => 'images/gear/mouse.jpg'],
        ['name' => 'Huawei MatePad 12X',  'spec' => '12-inch · 256GB',            'image' => 'images/gear/tablet.jpg'],
        ['name' => 'Samsung A35 5G',      'spec' => '256GB Daily Driver',         'image' => 'images/gear/cellphone.jpg'],
        ['name' => 'JBL Flip 6',          'spec' => 'Bluetooth 5.1 Speaker',      'image' => 'images/gear/speaker.jpg'],
        ['name' => 'JBL Tune 520BT',      'spec' => '57H Playtime Headphones',    'image' => 'images/gear/headphone.png'],
    ];
@endphp

<section id="gear" class="reveal scroll-mt-24">
    <div class="flex flex-wrap items-baseline justify-between gap-2">
        <h2 class="font-pixel text-sm text-[var(--ink-muted)]">06 / gear</h2>

        <button type="button"
                id="open-setup-modal"
                class="inline-flex min-h-[36px] items-center font-mono text-xs text-[var(--ink)] underline decoration-[var(--border-strong)] underline-offset-4 transition-colors hover:decoration-[var(--ink)]">
            See full desk setup
        </button>
    </div>

    <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach ($gear as $item)
            <div class="group rounded-xl border border-[var(--border)] bg-[var(--surface)] p-2.5 transition-colors hover:border-[var(--border-strong)]">
                <div class="aspect-[4/3] w-full overflow-hidden rounded-lg border border-[var(--border)] bg-[var(--bg)]">
                    <img src="{{ asset($item['image']) }}"
                         alt="{{ $item['name'] }}"
                         width="320"
                         height="240"
                         loading="lazy"
                         decoding="async"
                         class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                </div>
                <p class="mt-2.5 text-xs font-semibold leading-snug text-[var(--ink)]">{{ $item['name'] }}</p>
                <p class="mt-0.5 font-mono text-[10px] leading-snug text-[var(--ink-muted)]">{{ $item['spec'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Full desk setup modal --}}
<div id="setup-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="setup-modal-title"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4 backdrop-blur-xs">
    <div class="relative w-full max-w-3xl rounded-xl border border-[var(--border)] bg-[var(--bg)] p-3 shadow-2xl">
        <div class="mb-2.5 flex items-center justify-between gap-4 px-1">
            <p id="setup-modal-title" class="font-mono text-xs text-[var(--ink)]">Full desk setup</p>
            <button type="button"
                    id="close-setup-modal"
                    aria-label="Close desk setup preview"
                    class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-[var(--border)] text-[var(--ink)] transition-colors hover:bg-[var(--surface)]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <img src="{{ asset('images/gear/full-setup.jpg') }}"
             alt="Kenn's full desk setup"
             width="1200"
             height="800"
             loading="lazy"
             class="max-h-[78vh] w-full rounded-lg border border-[var(--border)] object-contain">
    </div>
</div>
