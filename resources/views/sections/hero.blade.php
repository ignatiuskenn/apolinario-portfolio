<section id="home" class="scroll-mt-24">
    {{-- 2-column editorial hero: portrait + intro --}}
    <div class="flex flex-col gap-7 sm:flex-row sm:items-start sm:gap-9">
        {{-- Square halftone-styled portrait; swaps photo between light & dark mode --}}
        <div class="portrait-frame relative h-36 w-36 shrink-0 overflow-hidden rounded-2xl border border-[var(--border)] bg-[var(--surface)] sm:h-44 sm:w-44">
            <img src="{{ asset('images/kenn.png') }}"
                 alt="Portrait of Kenn Ignatius P. Apolinario"
                 width="176"
                 height="176"
                 fetchpriority="high"
                 decoding="async"
                 class="portrait-halftone h-full w-full object-cover dark:hidden">
            <img src="{{ asset('images/profile.png') }}"
                 alt="Portrait of Kenn Ignatius P. Apolinario"
                 width="176"
                 height="176"
                 fetchpriority="high"
                 decoding="async"
                 class="portrait-halftone hidden h-full w-full object-cover dark:block">
        </div>

        <div class="min-w-0 flex-1">
            <h1 class="font-pixel text-2xl leading-tight tracking-tight text-[var(--ink)] sm:text-[2.15rem]">
                Kenn Apolinario
            </h1>

            <p class="mt-2 font-mono text-xs text-[var(--ink-muted)]">
                BSIT Programming Student · Sogod, Southern Leyte, Philippines
            </p>

            <p class="mt-4 text-[15px] leading-relaxed text-[var(--ink-secondary)]">
                I build
                <span class="mx-0.5 inline-flex items-center rounded-md border border-[var(--border)] bg-[var(--surface)] px-2 py-0.5 font-mono text-xs font-medium text-[var(--ink)]">full-stack web</span>
                apps with React, Laravel, and PostgreSQL, alongside
                <span class="mx-0.5 inline-flex items-center rounded-md border border-[var(--border)] bg-[var(--surface)] px-2 py-0.5 font-mono text-xs font-medium text-[var(--ink)]">IoT &amp; ESP32</span>
                hardware systems. I practice
                <span class="mx-0.5 inline-flex items-center rounded-md border border-[var(--border)] bg-[var(--surface)] px-2 py-0.5 font-mono text-xs font-medium text-[var(--ink)]">agentic engineering</span>
                to ship reliable software faster, and I am actively seeking a Web or Software Development Internship (OJT).
            </p>

            {{-- Monospace social links --}}
            <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 font-mono text-xs">
                <a href="https://github.com/ignatiuskenn"
                   target="_blank"
                   rel="noopener"
                   class="text-[var(--ink)] underline decoration-[var(--border-strong)] underline-offset-4 transition-colors hover:decoration-[var(--ink)]">
                    github
                </a>
                <a href="https://www.linkedin.com/in/kenn-ignatius-apolinario-969527435/"
                   target="_blank"
                   rel="noopener"
                   class="text-[var(--ink)] underline decoration-[var(--border-strong)] underline-offset-4 transition-colors hover:decoration-[var(--ink)]">
                    linkedin
                </a>
                <a href="https://www.instagram.com/sinigang_na_pakbet/"
                   target="_blank"
                   rel="noopener"
                   class="text-[var(--ink)] underline decoration-[var(--border-strong)] underline-offset-4 transition-colors hover:decoration-[var(--ink)]">
                    instagram
                </a>
                <a href="https://www.facebook.com/kennignatius.apolinario.9"
                   target="_blank"
                   rel="noopener"
                   class="text-[var(--ink)] underline decoration-[var(--border-strong)] underline-offset-4 transition-colors hover:decoration-[var(--ink)]">
                    facebook
                </a>
                <a href="{{ asset('Kenn_Ignatius_Apolinario_Resume.pdf') }}"
                   target="_blank"
                   rel="noopener"
                   class="text-[var(--ink)] underline decoration-[var(--border-strong)] underline-offset-4 transition-colors hover:decoration-[var(--ink)]">
                    resume.pdf
                </a>
            </div>
        </div>
    </div>

    {{-- 2-row hairline-divided highlights & verified metrics strip --}}
    <div class="mt-10 overflow-hidden rounded-xl border border-[var(--border)] bg-[var(--surface)]">
        <div class="grid grid-cols-1 divide-y divide-[var(--border)] sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="px-4 py-3.5">
                <p class="text-sm font-semibold text-[var(--ink)]">SLSU Tomas Oppus</p>
                <p class="mt-0.5 font-mono text-[11px] uppercase tracking-wider text-[var(--ink-muted)]">BSIT · Class of 2027</p>
            </div>
            <div class="px-4 py-3.5">
                <p class="text-sm font-semibold text-[var(--ink)]">Computer Society</p>
                <p class="mt-0.5 font-mono text-[11px] uppercase tracking-wider text-[var(--ink-muted)]">ComSoc Member</p>
            </div>
            <div class="px-4 py-3.5">
                <p class="flex items-center gap-2 text-sm font-semibold text-[var(--ink)]">
                    <span class="h-2 w-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                    Web / SWE OJT
                </p>
                <p class="mt-0.5 font-mono text-[11px] uppercase tracking-wider text-[var(--ink-muted)]">Available for Internship</p>
            </div>
        </div>

        <div class="grid grid-cols-3 divide-x divide-[var(--border)] border-t border-[var(--border)] bg-[var(--bg)]">
            <a href="#education" class="block px-4 py-3.5 transition-colors hover:bg-[var(--surface)]">
                <p class="font-pixel text-base text-[var(--ink)] sm:text-lg">1.40</p>
                <p class="mt-0.5 font-mono text-[10px] uppercase tracking-wider text-[var(--ink-muted)]">GWA · 2x Dean's List</p>
            </a>
            <a href="#projects" class="block px-4 py-3.5 transition-colors hover:bg-[var(--surface)]">
                <p class="font-pixel text-base text-[var(--ink)] sm:text-lg">06</p>
                <p class="mt-0.5 font-mono text-[10px] uppercase tracking-wider text-[var(--ink-muted)]">Projects Built</p>
            </a>
            <a href="#certifications" class="block px-4 py-3.5 transition-colors hover:bg-[var(--surface)]">
                <p class="font-pixel text-base text-[var(--ink)] sm:text-lg">06</p>
                <p class="mt-0.5 font-mono text-[10px] uppercase tracking-wider text-[var(--ink-muted)]">Coursera Certs</p>
            </a>
        </div>
    </div>

    {{-- Subtle halftone transition band --}}
    <div aria-hidden="true" class="halftone-band mt-12 h-8 w-full"></div>
</section>
