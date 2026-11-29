@php
    $featuredProjects = [
        [
            'title'    => 'ENVY: Athletic & Streetwear E-Commerce Store',
            'category' => 'full-stack',
            'period'   => 'Nov 2026',
            'status'   => 'Shipped',
            'summary'  => 'Full-stack e-commerce storefront and role-protected admin dashboard featuring an interactive 3D spatial garment rack.',
            'points'   => [
                'Built storefront and admin dashboard with React, Laravel REST APIs, PostgreSQL, Three.js, and GSAP.',
                'Engineered transactional checkout with row-level database locking, live stock and price conflict detection, and order-item snapshots.',
            ],
            'tags'     => ['React', 'Laravel', 'PHP', 'PostgreSQL', 'Tailwind CSS', 'Three.js', 'GSAP'],
            'repo'     => 'https://github.com/ignatiuskenn/ENVY',
        ],
        [
            'title'    => 'Online Catering Ordering & Management System',
            'category' => 'full-stack',
            'period'   => 'Jun - Jul 2026',
            'status'   => 'Shipped',
            'summary'  => 'Multi-role web platform (Customer, Admin, Driver) automating order-taking that local caterers previously managed manually in Messenger chat.',
            'points'   => [
                'Implemented GCash QR checkout and automated email notifications across order placement to delivery.',
                'Built an admin dashboard to manage drivers, track 6-month sales trends, and export monthly reports to CSV.',
            ],
            'tags'     => ['Laravel', 'PHP', 'PostgreSQL', 'MySQL', 'Tailwind CSS', 'JavaScript'],
            'repo'     => 'https://github.com/ignatiuskenn/ENVYCateringSystem',
        ],
    ];

    $otherProjects = [
        [
            'title'    => 'Wi-Fi-Controlled Multi-Mode Robotic Car',
            'category' => 'iot',
            'period'   => 'Apr - May 2026',
            'status'   => 'Hardware + Web',
            'summary'  => 'ESP32 robotic car with a responsive OLED face and 6 operating modes (voice command, obstacle avoidance, target following, maze solving, edge detection, manual D-pad) controlled in real time over Laravel Reverb.',
            'tags'     => ['ESP32', 'C/C++ (Arduino)', 'Laravel', 'Laravel Reverb'],
            'repo'     => null,
            'link'     => 'https://ignatiuskenn.github.io/HIM-Controller/',
            'linkText' => 'Open controller',
            'video'    => 'https://drive.google.com/file/d/1RavFNfFxNHlWMRxUL4w6Xw7GQyZZ3TG5/view?usp=sharing',
        ],
        [
            'title'    => 'ATLAS: Attendance Tracking, Logging & Analytics System',
            'category' => 'mobile',
            'period'   => 'Aug 2026 - Present',
            'status'   => 'Capstone',
            'summary'  => 'Departmental mobile attendance system using Geofencing and Facial Recognition to replace manual paper sign-in sheets during school events. Contributed to app architecture, workflows, and validation logic.',
            'tags'     => ['Flutter', 'Firebase', 'Cloud Functions'],
            'repo'     => 'https://github.com/ignatiuskenn/Atlas',
            'link'     => null,
            'video'    => null,
        ],
        [
            'title'    => 'Ollie: Local Food Delivery App',
            'category' => 'mobile',
            'period'   => 'Oct 2026 - Present',
            'status'   => 'In Development',
            'summary'  => 'Mobile food ordering and delivery app built to help local eateries (karenderyas) and food vendors sell meals online, handling store menus, customer orders, and delivery tracking.',
            'tags'     => ['React Native (Expo)', 'NestJS', 'PostgreSQL', 'Prisma'],
            'repo'     => 'https://github.com/ignatiuskenn/Ollie',
            'link'     => null,
            'video'    => null,
        ],
        [
            'title'    => 'Personal Portfolio',
            'category' => 'full-stack',
            'period'   => 'Sept 2026',
            'status'   => 'Live',
            'summary'  => 'Responsive developer portfolio built with Laravel, Tailwind CSS, and an integrated Gemini Q&A assistant, containerized with Docker and deployed on Render.',
            'tags'     => ['Laravel', 'Tailwind CSS', 'Docker', 'Render'],
            'repo'     => 'https://github.com/ignatiuskenn/apolinario-portfolio',
            'link'     => null,
            'video'    => null,
        ],
    ];
@endphp

<section id="projects" class="reveal scroll-mt-24">
    <div class="flex flex-wrap items-baseline justify-between gap-4">
        <h2 class="font-pixel text-sm text-[var(--ink-muted)]">01 / projects</h2>

        {{-- Interactive category filter --}}
        <div role="group" aria-label="Filter projects by category" class="flex flex-wrap items-center gap-1.5 font-mono text-[11px]">
            <button type="button" data-project-filter="all" aria-pressed="true"
                    class="project-filter-btn min-h-[34px] rounded-md border border-[var(--ink)] bg-[var(--ink)] px-2.5 py-1 text-[var(--bg)] transition-colors">
                All (6)
            </button>
            <button type="button" data-project-filter="full-stack" aria-pressed="false"
                    class="project-filter-btn min-h-[34px] rounded-md border border-[var(--border)] bg-[var(--surface)] px-2.5 py-1 text-[var(--ink-muted)] transition-colors hover:border-[var(--border-strong)] hover:text-[var(--ink)]">
                Full-Stack
            </button>
            <button type="button" data-project-filter="mobile" aria-pressed="false"
                    class="project-filter-btn min-h-[34px] rounded-md border border-[var(--border)] bg-[var(--surface)] px-2.5 py-1 text-[var(--ink-muted)] transition-colors hover:border-[var(--border-strong)] hover:text-[var(--ink)]">
                Mobile
            </button>
            <button type="button" data-project-filter="iot" aria-pressed="false"
                    class="project-filter-btn min-h-[34px] rounded-md border border-[var(--border)] bg-[var(--surface)] px-2.5 py-1 text-[var(--ink-muted)] transition-colors hover:border-[var(--border-strong)] hover:text-[var(--ink)]">
                IoT
            </button>
        </div>
    </div>

    {{-- Flagship 2-card editorial highlight --}}
    <div class="mt-6 grid grid-cols-1 gap-4">
        @foreach ($featuredProjects as $project)
            <article data-project-card data-category="{{ $project['category'] }}"
                     class="card-editorial rounded-xl p-5 sm:p-6">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h3 class="text-base font-semibold tracking-tight text-[var(--ink)]">
                        {{ $project['title'] }}
                    </h3>
                    <span class="font-mono text-xs text-[var(--ink-muted)]">{{ $project['period'] }}</span>
                </div>

                <p class="mt-2 text-sm leading-relaxed text-[var(--ink-secondary)]">
                    {{ $project['summary'] }}
                </p>

                <ul class="mt-3.5 space-y-1.5 text-sm text-[var(--ink-secondary)]">
                    @foreach ($project['points'] as $point)
                        <li class="flex items-start gap-2.5">
                            <span class="mt-2 h-1 w-1 shrink-0 rounded-full bg-[var(--ink-muted)]" aria-hidden="true"></span>
                            <span>{{ $point }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-[var(--border)] pt-4">
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($project['tags'] as $tag)
                            <span class="rounded-md border border-[var(--border)] bg-[var(--bg)] px-2 py-0.5 font-mono text-[11px] text-[var(--ink-secondary)]">
                                {{ $tag }}
                            </span>
                        @endforeach
                    </div>

                    @if ($project['repo'])
                        <a href="{{ $project['repo'] }}"
                           target="_blank"
                           rel="noopener"
                           class="inline-flex min-h-[36px] shrink-0 items-center gap-2 rounded-lg border border-[var(--border-strong)] bg-[var(--bg)] px-3 py-1.5 font-mono text-xs font-medium text-[var(--ink)] transition-colors hover:border-[var(--ink)] hover:bg-[var(--ink)] hover:text-[var(--bg)]">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 .5C5.65.5.5 5.65.5 12c0 5.09 3.29 9.4 7.86 10.93.58.1.79-.25.79-.56 0-.28-.01-1.02-.02-2-3.2.7-3.88-1.54-3.88-1.54-.52-1.33-1.28-1.68-1.28-1.68-1.04-.72.08-.7.08-.7 1.15.08 1.76 1.18 1.76 1.18 1.03 1.75 2.7 1.25 3.36.96.1-.74.4-1.25.73-1.54-2.55-.29-5.24-1.28-5.24-5.7 0-1.26.45-2.29 1.18-3.1-.12-.29-.51-1.46.11-3.05 0 0 .96-.31 3.15 1.18a10.9 10.9 0 0 1 5.74 0c2.19-1.49 3.15-1.18 3.15-1.18.62 1.59.23 2.76.11 3.05.74.81 1.18 1.84 1.18 3.1 0 4.43-2.7 5.41-5.26 5.69.42.36.78 1.08.78 2.17 0 1.57-.01 2.83-.01 3.22 0 .31.21.67.8.56C20.71 21.39 24 17.08 24 12c0-6.35-5.15-11.5-12-11.5Z"/>
                            </svg>
                            <span>View repository</span>
                        </a>
                    @endif
                </div>
            </article>
        @endforeach
    </div>

    {{-- Compact hairline-divided index for remaining projects --}}
    <div class="mt-4 divide-y divide-[var(--border)] border-t border-b border-[var(--border)]">
        @foreach ($otherProjects as $project)
            <article data-project-card data-category="{{ $project['category'] }}"
                     class="py-5 transition-colors">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h3 class="text-[15px] font-semibold text-[var(--ink)]">{{ $project['title'] }}</h3>
                        <span class="rounded border border-[var(--border)] bg-[var(--surface)] px-1.5 py-0.5 font-mono text-[10px] uppercase tracking-wider text-[var(--ink-muted)]">
                            {{ $project['status'] }}
                        </span>
                    </div>
                    <span class="font-mono text-xs text-[var(--ink-muted)]">{{ $project['period'] }}</span>
                </div>

                <p class="mt-2 text-sm leading-relaxed text-[var(--ink-secondary)]">
                    {{ $project['summary'] }}
                </p>

                <div class="mt-3.5 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($project['tags'] as $tag)
                            <span class="rounded-md border border-[var(--border)] bg-[var(--surface)] px-2 py-0.5 font-mono text-[11px] text-[var(--ink-secondary)]">
                                {{ $tag }}
                            </span>
                        @endforeach
                    </div>

                    @if ($project['repo'])
                        <a href="{{ $project['repo'] }}"
                           target="_blank"
                           rel="noopener"
                           class="inline-flex min-h-[36px] shrink-0 items-center gap-2 rounded-lg border border-[var(--border-strong)] bg-[var(--surface)] px-3 py-1.5 font-mono text-xs font-medium text-[var(--ink)] transition-colors hover:border-[var(--ink)] hover:bg-[var(--ink)] hover:text-[var(--bg)]">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 .5C5.65.5.5 5.65.5 12c0 5.09 3.29 9.4 7.86 10.93.58.1.79-.25.79-.56 0-.28-.01-1.02-.02-2-3.2.7-3.88-1.54-3.88-1.54-.52-1.33-1.28-1.68-1.28-1.68-1.04-.72.08-.7.08-.7 1.15.08 1.76 1.18 1.76 1.18 1.03 1.75 2.7 1.25 3.36.96.1-.74.4-1.25.73-1.54-2.55-.29-5.24-1.28-5.24-5.7 0-1.26.45-2.29 1.18-3.1-.12-.29-.51-1.46.11-3.05 0 0 .96-.31 3.15 1.18a10.9 10.9 0 0 1 5.74 0c2.19-1.49 3.15-1.18 3.15-1.18.62 1.59.23 2.76.11 3.05.74.81 1.18 1.84 1.18 3.1 0 4.43-2.7 5.41-5.26 5.69.42.36.78 1.08.78 2.17 0 1.57-.01 2.83-.01 3.22 0 .31.21.67.8.56C20.71 21.39 24 17.08 24 12c0-6.35-5.15-11.5-12-11.5Z"/>
                            </svg>
                            <span>View repository</span>
                        </a>
                    @elseif ($project['link'] || $project['video'])
                        <div class="flex items-center gap-4 font-mono text-xs">
                            @if ($project['link'])
                                <a href="{{ $project['link'] }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="text-[var(--ink)] underline decoration-[var(--border-strong)] underline-offset-4 transition-colors hover:decoration-[var(--ink)]">
                                    {{ $project['linkText'] }}
                                </a>
                            @endif
                            @if ($project['video'])
                                <a href="{{ $project['video'] }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="text-[var(--ink-muted)] underline decoration-[var(--border-strong)] underline-offset-4 transition-colors hover:text-[var(--ink)] hover:decoration-[var(--ink)]">
                                    Watch video
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
</section>
