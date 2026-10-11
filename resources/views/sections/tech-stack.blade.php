@php
    $techStack = [
        'Frontend' => ['HTML', 'CSS', 'Tailwind CSS', 'JavaScript', 'React',],
        'Backend / Frameworks' => ['PHP', 'C (Arduino)', 'MySQL', 'PostgreSQL', 'Laravel', 'Node.js', 'Next.js', ],
        'Version Control / Software Tools' => ['Git', 'GitHub', 'VS Code', 'Arduino IDE', 'Docker', 'Infinity Free', 'Render', 'Vercel', ],
        'AI Tools' => ['Claude', 'ChatGPT', 'Gemini'],
    ];
@endphp

<x-card id="skills" title="Tech Stack" class="reveal lg:col-span-2">
    <div class="space-y-6">
        @foreach ($techStack as $category => $items)
            <div>
                <h3 class="mb-3 text-sm font-semibold tracking-wide text-slate-500 uppercase dark:text-slate-400">{{ $category }}</h3>

                <div class="flex flex-wrap gap-2">
                    @foreach ($items as $item)
                        <span class="rounded-md bg-slate-50 px-3 py-1.5 text-sm font-medium text-slate-700 ring-1 ring-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700">
                            {{ $item }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</x-card>