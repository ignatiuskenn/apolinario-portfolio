<section id="home" class="pt-32 pb-16">
    <div class="reveal mx-auto flex max-w-5xl flex-col items-center gap-8 px-6 text-center sm:flex-row sm:text-left">

        {{-- Profile photo --}}
        <img src="{{ asset('images/kenn.png') }}"
            alt="Kenn Ignatius P. Apolinario"
            class="h-40 w-40 shrink-0 rounded-3xl object-cover shadow-md ring-1 ring-black/5 sm:h-44 sm:w-44 dark:ring-white/10">

        <div>
            {{-- Name + verified badge --}}
            <h1 class="flex items-center justify-center gap-2 text-2xl font-bold tracking-tight text-slate-900 sm:justify-start sm:text-3xl dark:text-white">
                Kenn Ignatius P. Apolinario
                <svg class="h-6 w-6 shrink-0 text-blue-500" viewBox="0 0 24 24" fill="currentColor" aria-label="Verified">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0 1 12 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 0 1 3.498 1.307 4.491 4.491 0 0 1 1.307 3.497A4.49 4.49 0 0 1 21.75 12a4.49 4.49 0 0 1-1.549 3.397 4.491 4.491 0 0 1-1.307 3.497 4.491 4.491 0 0 1-3.497 1.307A4.49 4.49 0 0 1 12 21.75a4.49 4.49 0 0 1-3.397-1.549 4.49 4.49 0 0 1-3.498-1.306 4.491 4.491 0 0 1-1.307-3.498A4.49 4.49 0 0 1 2.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 0 1 1.307-3.497 4.49 4.49 0 0 1 3.497-1.307Zm7.007 6.387a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" />
                </svg>
            </h1>

            {{-- Location --}}
            <p class="mt-2 flex items-center justify-center gap-2 text-sm text-slate-500 sm:justify-start dark:text-slate-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
                Sogod, Southern Leyte, Philippines
            </p>

            {{-- Role --}}
            <p class="mt-4 text-lg text-slate-800 dark:text-slate-200">BSIT Student / Aspiring Full Stack Web Developer</p>

            {{-- Links --}}
            <div class="mt-6 flex flex-wrap items-center justify-center gap-3 text-sm font-semibold sm:justify-start">

                {{-- View Resume --}}
                <a href="{{ asset('Kenn_Ignatius_Apolinario_Resume.pdf') }}" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 rounded-lg border border-slate-900 bg-slate-900 px-5 py-2.5 text-white transition duration-200 hover:-translate-y-0.5 hover:bg-slate-800 hover:shadow-lg dark:border-white dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <line x1="10" y1="9" x2="8" y2="9"></line>
                    </svg>
                    View Resume
                </a>

                {{-- Send Email --}}
                <a href="mailto:ignatiuskenn23@gmail.com"
                class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-slate-900 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-slate-300 hover:bg-slate-50 hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:hover:border-slate-600 dark:hover:bg-slate-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                    </svg>
                    Send Email
                </a>

            </div>
        </div>
    </div>
</section>