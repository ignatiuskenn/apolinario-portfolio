@php
    $projects = [
        [
            'title'   => 'Online Catering Ordering and Management System',
            'link'    => 'https://drive.google.com/file/d/1k5PhFc0N3FWMMfsuv3Tpl04bdE6XcaSA/view?usp=sharing',
            'video'   => null,
            'points'  => [
                'Built a web platform that automates order-taking, which local food caterers often handle manually through Messenger chat.',
                'Implemented GCash payment: the admin uploads a GCash QR code and customers scan it at checkout.',
                'Integrated email notifications for new/cancelled orders and order status updates.',
                'Built an admin dashboard for managing orders, drivers, sales, and analytics.',
            ],
            'tags'    => ['Laravel', 'PHP', 'PostgreSQL', 'MySQL', 'HTML', 'CSS', 'Tailwind CSS', 'JavaScript', 'Git', 'Github'],
        ],
        [
            'title'   => 'Wi-Fi-Controlled Multi-Mode Robotic Car',
            'link'    => 'https://ignatiuskenn.github.io/HIM-Controller/',
            'video'   => 'https://drive.google.com/file/d/1RavFNfFxNHlWMRxUL4w6Xw7GQyZZ3TG5/view?usp=sharing',
            'points'  => [
                'Built a robotic car with a responsive robotic face and six operating modes: obstacle avoidance, target following, manual D-pad control, maze solving, edge detection, and voice command.',
                'Integrated a different components like ultrasonic sensor, servo motor, L298N motor driver, BFD-1000 sensor, and OLED display into one robotic car',
                'Developed a web-based control interface using Laravel for controlling and monitoring the car.',
                'Used Laravel Reverb for real-time communication between the web app and the ESP32.',
            ],
            'tags'    => ['ESP32', 'Laravel', 'Laravel Reverb', 'C/Arduino'],
        ],
    ];
@endphp

<x-card id="projects" title="Projects" class="reveal lg:col-span-3">
    <p class="mb-4 text-sm text-slate-500 dark:text-slate-400">Tap a project title to open it.</p>

    <div class="grid gap-6 md:grid-cols-2">
        @foreach ($projects as $project)
            <div class="rounded-lg border border-slate-200 p-5 transition duration-300 hover:-translate-y-1 hover:border-slate-300 hover:shadow-lg dark:border-slate-700 dark:hover:border-slate-600">

                <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                    <a href="{{ $project['link'] }}" target="_blank" rel="noopener"
                       class="inline-flex items-start gap-1.5 text-base font-semibold text-slate-900 underline decoration-slate-300 underline-offset-4 transition hover:decoration-slate-900 dark:text-white dark:decoration-slate-600 dark:hover:decoration-white">
                        {{ $project['title'] }}
                        <svg class="mt-1 h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H18m0 0v4.5M18 6l-7.5 7.5M10.5 6H7.5A2.25 2.25 0 0 0 5.25 8.25v8.25A2.25 2.25 0 0 0 7.5 18.75h8.25A2.25 2.25 0 0 0 18 16.5v-3" />
                        </svg>
                    </a>

                    @if ($project['video'])
                        <a href="{{ $project['video'] }}" target="_blank" rel="noopener"
                           class="inline-flex shrink-0 items-center gap-1 text-xs font-medium text-slate-500 underline decoration-slate-300 underline-offset-4 transition hover:text-slate-700 hover:decoration-slate-700 dark:text-slate-400 dark:decoration-slate-600 dark:hover:text-slate-200 dark:hover:decoration-slate-200">
                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                            Watch Video
                        </a>
                    @endif
                </div>

                <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-slate-600 marker:text-slate-400 dark:text-slate-300 dark:marker:text-slate-600">
                    @foreach ($project['points'] as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>

                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($project['tags'] as $tag)
                        <span class="rounded-md bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-700 ring-1 ring-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700">
                            {{ $tag }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</x-card>