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
    <div class="grid gap-6 md:grid-cols-2">
        @foreach ($projects as $project)
            <div class="rounded-lg border border-slate-200 p-5 transition duration-300 hover:-translate-y-1 hover:border-slate-300 hover:shadow-lg dark:border-slate-700 dark:hover:border-slate-600">

                <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                    <a href="{{ $project['link'] }}" target="_blank" rel="noopener"
                       class="text-base font-semibold text-slate-900 underline decoration-transparent transition hover:decoration-slate-900 dark:text-white dark:hover:decoration-white">
                        {{ $project['title'] }}
                    </a>

                    @if ($project['video'])
                        <a href="{{ $project['video'] }}" target="_blank" rel="noopener"
                           class="shrink-0 text-xs font-medium text-slate-500 underline decoration-transparent transition hover:text-slate-700 hover:decoration-slate-700 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:decoration-slate-200">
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