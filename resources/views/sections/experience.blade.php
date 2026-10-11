@php
    $experiences = [
        [
            'role'    => 'Web Developer',
            'type'    => 'Project-Based Experience',
            'company' => 'Independent Project',
            'place'   => 'Southern Leyte',
            'points'  => [
                'Developed a Laravel-based ordering and management system, handling database design and both the customer and admin interfaces.',
                'Delivered a complete end-to-end platform that automates order-taking for local food caterers.',
                'Designed and implemented web development, database management and order processing features.',
                'Applied programming and problem-solving skills to real-world business requirements.',
            ],
            'tags'    => ['Laravel', 'PHP', 'PostgreSQL', 'MySQL', 'Docker', 'JavaScript', 'HTML', 'CSS', 'Tailwind CSS', 'Git', 'Github'],
        ],
    ];
@endphp

<x-card id="experience" title="Experience" class="reveal lg:col-span-1 lg:row-span-2">
    <ol class="relative border-l border-slate-200 dark:border-slate-700">
        @foreach ($experiences as $job)
            <li class="relative pb-8 pl-6 last:pb-0">

                {{-- Timeline dot --}}
                <span class="absolute top-2 -left-[7px] h-3 w-3 rounded-full border-2 border-white bg-emerald-500 dark:border-slate-900"></span>

                <h3 class="text-base font-semibold text-slate-900 dark:text-white">{{ $job['role'] }}</h3>

                <span class="mt-1 inline-block rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-400 dark:ring-emerald-500/30">
                    {{ $job['type'] }}
                </span>

                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ $job['company'] }} &middot; {{ $job['place'] }}</p>

                <ul class="mt-4 list-disc space-y-2 pl-5 text-sm text-slate-600 marker:text-slate-400 dark:text-slate-300 dark:marker:text-slate-600">
                    @foreach ($job['points'] as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>

                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($job['tags'] as $tag)
                        <span class="rounded-md bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-700 ring-1 ring-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700">
                            {{ $tag }}
                        </span>
                    @endforeach
                </div>

            </li>
        @endforeach
    </ol>
</x-card>