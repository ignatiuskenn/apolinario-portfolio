@php
    $navSections = [
        ['id' => 'home',           'label' => 'Overview'],
        ['id' => 'projects',       'label' => 'Projects'],
        ['id' => 'experience',     'label' => 'Experience'],
        ['id' => 'stack',          'label' => 'Stack'],
        ['id' => 'education',      'label' => 'Education'],
        ['id' => 'certifications', 'label' => 'Certifications'],
        ['id' => 'gear',           'label' => 'Gear'],
        ['id' => 'gallery',        'label' => 'Gallery'],
    ];
@endphp

{{-- Desktop persistent left sidebar (>= 1024px) --}}
<aside aria-label="Primary navigation"
       class="fixed inset-y-0 left-0 z-40 hidden w-60 flex-col justify-between border-r border-[var(--border)] bg-[var(--bg)] px-6 py-8 lg:flex">

    <div class="space-y-8">
        {{-- Brand mark --}}
        <div>
            <a href="#home" class="inline-block font-pixel text-base tracking-tight text-[var(--ink)] transition-opacity hover:opacity-75">
                Kenn Apolinario
            </a>
            <p class="mt-1.5 flex items-center gap-2 font-mono text-[11px] text-[var(--ink-muted)]">
                <span class="h-2 w-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                Open for OJT / Internship
            </p>
        </div>

        {{-- Section navigation --}}
        <nav aria-label="Portfolio sections">
            <ul class="space-y-1 font-mono text-xs">
                @foreach ($navSections as $item)
                    <li>
                        <a href="#{{ $item['id'] }}"
                           data-nav-link="{{ $item['id'] }}"
                           class="sidebar-link group flex min-h-[36px] items-center gap-2 rounded-md px-2.5 py-1.5 text-[var(--ink-muted)] transition-colors hover:bg-[var(--surface)] hover:text-[var(--ink)]">
                            <span class="nav-arrow w-4 shrink-0 whitespace-nowrap font-mono text-[11px] opacity-0 transition-opacity" aria-hidden="true">-&gt;</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        {{-- Primary actions --}}
        <div class="border-t border-[var(--border)] pt-6 space-y-2">
            <button type="button"
                    data-open-ask
                    class="flex min-h-[40px] w-full items-center justify-between rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 py-2 font-mono text-xs text-[var(--ink)] transition-colors hover:border-[var(--border-strong)]">
                <span>Ask anything</span>
                <kbd class="rounded border border-[var(--border-strong)] bg-[var(--bg)] px-1.5 py-0.5 font-mono text-[10px] text-[var(--ink-muted)]">Alt+K</kbd>
            </button>

            <a href="{{ asset('Kenn_Ignatius_Apolinario_Resume.pdf') }}"
               target="_blank"
               rel="noopener"
               class="flex min-h-[40px] w-full items-center justify-between rounded-lg border border-[var(--ink)] bg-[var(--ink)] px-3 py-2 font-mono text-xs font-medium text-[var(--bg)] transition-opacity hover:opacity-85">
                <span>View Resume</span>
                <span aria-hidden="true">PDF</span>
            </a>
        </div>
    </div>

    {{-- Bottom utilities: Theme segmented switch + direct contact --}}
    <div class="space-y-5 border-t border-[var(--border)] pt-5">
        {{-- 3-way theme toggle --}}
        <div>
            <p class="mb-2 font-mono text-[10px] uppercase tracking-wider text-[var(--ink-muted)]">Appearance</p>
            <div role="group" aria-label="Color theme" class="grid grid-cols-3 gap-1 rounded-lg border border-[var(--border)] bg-[var(--surface)] p-1">
                <button type="button" data-theme-set="system" aria-pressed="false"
                        class="theme-opt min-h-[32px] rounded-md px-2 py-1 font-mono text-[11px] text-[var(--ink-muted)] transition-colors hover:text-[var(--ink)]">
                    Sys
                </button>
                <button type="button" data-theme-set="light" aria-pressed="false"
                        class="theme-opt min-h-[32px] rounded-md px-2 py-1 font-mono text-[11px] text-[var(--ink-muted)] transition-colors hover:text-[var(--ink)]">
                    Light
                </button>
                <button type="button" data-theme-set="dark" aria-pressed="false"
                        class="theme-opt min-h-[32px] rounded-md px-2 py-1 font-mono text-[11px] text-[var(--ink-muted)] transition-colors hover:text-[var(--ink)]">
                    Dark
                </button>
            </div>
        </div>

        <div class="space-y-1.5">
            <p class="text-xs leading-relaxed text-[var(--ink-muted)]">
                For OJT, collabs, or projects, reach me at:
            </p>
            <a href="mailto:ignatiuskenn23@gmail.com"
               class="inline-flex items-center gap-1.5 font-mono text-[11px] text-[var(--ink)] underline decoration-[var(--border-strong)] underline-offset-4 transition-colors hover:decoration-[var(--ink)]">
                ignatiuskenn23@gmail.com
            </a>
        </div>
    </div>
</aside>

{{-- Mobile & tablet top bar (< 1024px) --}}
<header class="fixed inset-x-0 top-0 z-40 border-b border-[var(--border)] bg-[var(--bg)]/92 backdrop-blur-sm lg:hidden">
    <div class="mx-auto flex h-16 max-w-[780px] items-center justify-between px-5 sm:px-8">
        <a href="#home" class="font-pixel text-sm tracking-tight text-[var(--ink)]">
            Kenn Apolinario
        </a>

        <div class="flex items-center gap-2">
            <button type="button"
                    data-open-ask
                    aria-label="Ask anything"
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 font-mono text-xs text-[var(--ink)]">
                <span>Ask AI</span>
            </button>

            <button id="menu-button"
                    type="button"
                    aria-label="Open navigation menu"
                    aria-expanded="false"
                    aria-controls="mobile-drawer"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--bg)] text-[var(--ink)]">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>
    </div>
</header>

{{-- Mobile slide-over navigation sheet --}}
<div id="mobile-drawer"
     role="dialog"
     aria-modal="true"
     aria-label="Navigation menu"
     class="fixed inset-0 z-50 hidden lg:hidden">
    <div id="mobile-drawer-backdrop" class="fixed inset-0 bg-black/50"></div>

    <div class="fixed inset-y-0 right-0 flex w-72 max-w-[85vw] flex-col justify-between border-l border-[var(--border)] bg-[var(--bg)] p-6 shadow-xl">
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <span class="font-pixel text-sm text-[var(--ink)]">Navigation</span>
                <button id="mobile-drawer-close"
                        type="button"
                        aria-label="Close navigation menu"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-[var(--border)] text-[var(--ink)]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav aria-label="Mobile sections">
                <ul class="space-y-1 font-mono text-sm">
                    @foreach ($navSections as $item)
                        <li>
                            <a href="#{{ $item['id'] }}"
                               class="mobile-nav-link flex min-h-[44px] items-center rounded-md px-3 text-[var(--ink-secondary)] transition-colors hover:bg-[var(--surface)] hover:text-[var(--ink)]">
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>

        <div class="space-y-4 border-t border-[var(--border)] pt-5">
            <div role="group" aria-label="Color theme" class="grid grid-cols-3 gap-1 rounded-lg border border-[var(--border)] bg-[var(--surface)] p-1">
                <button type="button" data-theme-set="system" aria-pressed="false" class="theme-opt min-h-[40px] rounded-md font-mono text-xs text-[var(--ink-muted)]">Sys</button>
                <button type="button" data-theme-set="light" aria-pressed="false" class="theme-opt min-h-[40px] rounded-md font-mono text-xs text-[var(--ink-muted)]">Light</button>
                <button type="button" data-theme-set="dark" aria-pressed="false" class="theme-opt min-h-[40px] rounded-md font-mono text-xs text-[var(--ink-muted)]">Dark</button>
            </div>

            <a href="{{ asset('Kenn_Ignatius_Apolinario_Resume.pdf') }}"
               target="_blank"
               rel="noopener"
               class="flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[var(--ink)] px-4 font-mono text-xs font-medium text-[var(--bg)]">
                View Resume (PDF)
            </a>
        </div>
    </div>
</div>
