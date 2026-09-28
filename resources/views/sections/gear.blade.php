@php
    $gear = [
        ['name' => 'Acer Nitro V15 R7ZB',    'spec' => 'R5 6600H RTX 3050 16GB RAM', 'image' => 'images/gear/laptop.jpg'],
        ['name' => 'Skyworth H24G30F',   'spec' => '24-inch 1920X1080p IPS', 'image' => 'images/gear/monitor.png'],
        ['name' => 'ZI YOULANG K3',  'spec' => 'RGB Mechanical Keyboard', 'image' => 'images/gear/keyboard.jpg'],
        ['name' => 'Gaming Mouse',     'spec' => 'Silent Ergonomic Mouse', 'image' => 'images/gear/mouse.jpg'],
        ['name' => 'JBL Flip 6',   'spec' => '5.1 Bluetooth', 'image' => 'images/gear/speaker.jpg'],
        ['name' => 'Huawei Matepad 12X',    'spec' => '12-inch 256GB', 'image' => 'images/gear/tablet.jpg'],
        ['name' => 'Samsung A35 5G', 'spec' => '256GB', 'image' => 'images/gear/cellphone.jpg'],
        ['name' => 'JBL Tune 520BT', 'spec' => '57H Playtime ', 'image' => 'images/gear/headphone.png'],
    ];
@endphp

<x-card id="gear" title="My Gear" class="reveal lg:col-span-3">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-2">
        <p class="text-sm text-slate-500 dark:text-slate-400">
            The tools I use to build projects and stay productive.
        </p>

        <button type="button" id="open-setup-modal"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 underline decoration-slate-300 underline-offset-4 transition hover:text-slate-700 hover:decoration-slate-700 dark:text-slate-400 dark:decoration-slate-600 dark:hover:text-slate-200 dark:hover:decoration-slate-200">
            See My Full Setup
            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
            </svg>
        </button>
    </div>

    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">
        @foreach ($gear as $item)
            <div class="group rounded-lg border border-slate-200 p-3 transition duration-300 hover:-translate-y-1 hover:border-slate-300 hover:shadow-lg dark:border-slate-700 dark:hover:border-slate-600">

                <div class="flex h-28 w-full items-center justify-center overflow-hidden rounded-md bg-slate-50 ring-1 ring-inset ring-slate-200 dark:bg-slate-800 dark:ring-slate-700">
                    <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}"
                         class="h-full w-full rounded-md object-cover transition duration-300 group-hover:scale-110">
                </div>

                <p class="mt-3 text-sm font-semibold text-slate-900 dark:text-white">{{ $item['name'] }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $item['spec'] }}</p>

            </div>
        @endforeach
    </div>

</x-card>

{{-- Full setup modal --}}
<div id="setup-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4">
    <div class="relative max-h-[90vh] max-w-3xl">

        {{-- Close button --}}
        <button type="button" id="close-setup-modal" aria-label="Close"
                class="absolute -top-10 right-0 text-white transition hover:text-slate-300">
            <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        {{-- Placeholder: replace src once you have the photo, e.g. asset('images/gear/full-setup.jpg') --}}
        <img src="{{ asset('images/gear/full-setup.jpg') }}" alt="My full setup"
                class="max-h-[90vh] w-full rounded-lg object-contain shadow-2xl">
    </div>
</div>