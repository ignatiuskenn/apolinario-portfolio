@php
    $experiences = [
        [
            'year'    => '2026',
            'role'    => 'Full-Stack Web Developer',
            'type'    => 'Independent Project-Based',
            'org'     => 'Local Catering Platform · Southern Leyte',
            'summary' => 'Designed and built an end-to-end Laravel ordering and management platform with Customer, Admin, and Driver roles, GCash QR checkout, automated email updates, and CSV sales reporting.',
        ],
        [
            'year'    => '2026',
            'role'    => 'Systems & Mobile Developer',
            'type'    => 'Capstone Team Project',
            'org'     => 'ATLAS · SLSU Tomas Oppus',
            'summary' => 'Collaborated on a departmental mobile attendance platform using Flutter, Firebase, Cloud Functions, Geofencing, and Facial Recognition to replace paper sign-in sheets.',
        ],
    ];
@endphp

<section id="experience" class="reveal scroll-mt-24">
    <h2 class="font-pixel text-sm text-[var(--ink-muted)]">02 / experience</h2>

    <div class="mt-5 divide-y divide-[var(--border)] border-t border-b border-[var(--border)]">
        @foreach ($experiences as $item)
            <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-[72px_1fr] sm:gap-6">
                <span class="font-mono text-xs text-[var(--ink-muted)] sm:pt-0.5">{{ $item['year'] }}</span>

                <div>
                    <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                        <h3 class="text-[15px] font-semibold text-[var(--ink)]">{{ $item['role'] }}</h3>
                        <span class="font-mono text-xs text-[var(--ink-muted)]">{{ $item['org'] }}</span>
                    </div>

                    <p class="mt-1 font-mono text-[11px] uppercase tracking-wider text-[var(--ink-muted)]">
                        {{ $item['type'] }}
                    </p>

                    <p class="mt-2.5 text-sm leading-relaxed text-[var(--ink-secondary)]">
                        {{ $item['summary'] }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</section>
