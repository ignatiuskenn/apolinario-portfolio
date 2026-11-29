@php
    $certifications = [
        [
            'title'  => 'The Arduino Platform and C Programming',
            'issuer' => 'UC Irvine · Coursera',
            'date'   => 'Apr 2026',
            'image'  => 'images/certifications/arduino-platform-c.png',
        ],
        [
            'title'  => 'Introduction to Data Analytics',
            'issuer' => 'IBM · Coursera',
            'date'   => 'Apr 2026',
            'image'  => 'images/certifications/intro-data-analytics.png',
        ],
        [
            'title'  => 'Interfacing with the Arduino',
            'issuer' => 'UC Irvine · Coursera',
            'date'   => 'Feb 2026',
            'image'  => 'images/certifications/interfacing-arduino.png',
        ],
        [
            'title'  => 'Guided Website Development Project',
            'issuer' => 'Univ. of Washington · Coursera',
            'date'   => 'Feb 2026',
            'image'  => 'images/certifications/guided-website-development.png',
        ],
        [
            'title'  => 'Analysis for Business Systems',
            'issuer' => 'Univ. of Minnesota · Coursera',
            'date'   => 'Feb 2026',
            'image'  => 'images/certifications/analysis-for-business-systems.png',
        ],
        [
            'title'  => 'Introduction to Web Development with HTML, CSS, JavaScript',
            'issuer' => 'IBM · Coursera',
            'date'   => 'Feb 2026',
            'image'  => 'images/certifications/intro-web-development.png',
        ],
    ];
@endphp

<section id="certifications" class="reveal scroll-mt-24">
    <div class="flex flex-wrap items-baseline justify-between gap-2">
        <h2 class="font-pixel text-sm text-[var(--ink-muted)]">05 / certifications</h2>
        <span class="font-mono text-[11px] text-[var(--ink-muted)]">Select a card to inspect certificate</span>
    </div>

    <div class="mt-5 grid grid-cols-1 gap-3.5 sm:grid-cols-2 md:grid-cols-3">
        @foreach ($certifications as $cert)
            <button type="button"
                    class="open-cert-modal card-editorial group flex flex-col justify-between rounded-xl p-2 text-left"
                    data-image="{{ asset($cert['image']) }}"
                    data-title="{{ $cert['title'] }}">
                <div class="flex h-full w-full flex-col justify-between rounded-lg border border-[var(--border)] bg-[var(--bg)]/60 p-3.5">
                    <div>
                        <p class="font-mono text-[10px] uppercase tracking-wider text-[var(--ink-muted)]">{{ $cert['date'] }}</p>
                        <h3 class="mt-1.5 text-sm font-semibold leading-snug text-[var(--ink)]">
                            {{ $cert['title'] }}
                        </h3>
                    </div>

                    <div class="mt-4 flex items-end justify-between gap-2 border-t border-[var(--border)] pt-2.5">
                        <span class="font-mono text-[11px] leading-snug text-[var(--ink-muted)]">{{ $cert['issuer'] }}</span>
                        <span class="shrink-0 font-mono text-[10px] uppercase tracking-wider text-[var(--ink)] underline decoration-[var(--border-strong)] underline-offset-4 group-hover:decoration-[var(--ink)]">
                            View
                        </span>
                    </div>
                </div>
            </button>
        @endforeach
    </div>
</section>

{{-- Certificate viewer modal --}}
<div id="cert-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="cert-modal-title"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4 backdrop-blur-xs">
    <div class="relative w-full max-w-3xl rounded-xl border border-[var(--border)] bg-[var(--bg)] p-3 shadow-2xl">
        <div class="mb-2.5 flex items-center justify-between gap-4 px-1">
            <p id="cert-modal-title" class="truncate font-mono text-xs text-[var(--ink)]">Certificate</p>
            <button type="button"
                    id="close-cert-modal"
                    aria-label="Close certificate preview"
                    class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-[var(--border)] text-[var(--ink)] transition-colors hover:bg-[var(--surface)]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <img id="cert-modal-image"
             src=""
             alt=""
             width="1200"
             height="900"
             class="max-h-[78vh] w-full rounded-lg border border-[var(--border)] object-contain">
    </div>
</div>
