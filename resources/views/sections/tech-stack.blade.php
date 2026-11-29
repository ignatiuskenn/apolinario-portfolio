@php
    $stackGroups = [
        [
            'label'    => 'Languages & Frameworks',
            'dashed'   => false,
            'items'    => ['HTML', 'CSS', 'Tailwind CSS', 'JavaScript', 'React', 'Next.js', 'PHP', 'Laravel', 'Laravel Reverb', 'C/C++ (Arduino)', 'SQL'],
        ],
        [
            'label'    => 'Databases & Tools',
            'dashed'   => false,
            'items'    => ['PostgreSQL', 'MySQL', 'phpMyAdmin', 'Docker', 'Git', 'GitHub', 'Node.js (npm)', 'Arduino IDE', 'VS Code', 'Antigravity IDE'],
        ],
        [
            'label'    => 'AI & Agentic Dev',
            'dashed'   => false,
            'items'    => ['Antigravity', 'OpenCode', 'Obsidian', 'Claude', 'Gemini', 'ChatGPT'],
        ],
        [
            'label'    => 'Currently Exploring',
            'dashed'   => true,
            'items'    => ['React Native (Expo)', 'NestJS', 'Prisma ORM'],
        ],
    ];
@endphp

<section id="stack" class="reveal scroll-mt-24">
    <h2 class="font-pixel text-sm text-[var(--ink-muted)]">03 / stack</h2>

    <div class="mt-5 space-y-5">
        @foreach ($stackGroups as $group)
            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-[175px_1fr] sm:items-start">
                <h3 class="pt-1 font-mono text-xs text-[var(--ink-muted)]">{{ $group['label'] }}</h3>

                <div class="flex flex-wrap gap-2">
                    @foreach ($group['items'] as $skill)
                        <span class="rounded-lg border px-2.5 py-1 font-mono text-xs {{ $group['dashed'] ? 'border-dashed border-[var(--border-strong)] bg-transparent text-[var(--ink-muted)]' : 'border-[var(--border)] bg-[var(--surface)] text-[var(--ink)]' }}">
                            {{ $skill }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>
