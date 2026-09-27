<header class="fixed inset-x-0 top-0 z-50 border-b border-slate-200 bg-slate-50/80 backdrop-blur dark:border-slate-800 dark:bg-slate-950/80">
    <nav class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">

        <a href="#home" class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">
            Kenn<span class="text-emerald-400">.</span>dev
        </a>

        {{-- Desktop links --}}
        <div class="hidden items-center gap-8 md:flex">
            <ul class="flex items-center gap-8 text-sm font-medium">
                <li><a href="#about" class="text-slate-600 transition hover:text-emerald-600 dark:text-slate-300 dark:hover:text-emerald-400">About</a></li>
                <li><a href="#projects" class="text-slate-600 transition hover:text-emerald-600 dark:text-slate-300 dark:hover:text-emerald-400">Projects</a></li>
                <li><a href="#skills" class="text-slate-600 transition hover:text-emerald-600 dark:text-slate-300 dark:hover:text-emerald-400">Skills</a></li>
                <li><a href="#certifications" class="text-slate-600 transition hover:text-emerald-600 dark:text-slate-300 dark:hover:text-emerald-400">Certifications</a></li>
                <li><a href="#contact" class="text-slate-600 transition hover:text-emerald-600 dark:text-slate-300 dark:hover:text-emerald-400">Contact</a></li>
            </ul>

            <button id="theme-toggle" type="button" aria-label="Toggle dark mode"
                    class="rounded-md p-2 text-slate-600 transition hover:bg-slate-200 dark:text-slate-300 dark:hover:bg-slate-800">
                <svg id="theme-icon-sun" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
                <svg id="theme-icon-moon" class="hidden h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>
            </button>
        </div>

        {{-- Mobile controls --}}
        <div class="flex items-center gap-1 md:hidden">
            <button id="theme-toggle-mobile" type="button" aria-label="Toggle dark mode"
                    class="rounded-md p-2 text-slate-600 hover:bg-slate-200 dark:text-slate-300 dark:hover:bg-slate-800">
                <svg id="theme-icon-sun-mobile" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
                <svg id="theme-icon-moon-mobile" class="hidden h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>
            </button>

            <button id="menu-button" type="button" aria-label="Toggle menu"
                    class="rounded-md p-2 text-slate-600 hover:bg-slate-200 dark:text-slate-300 dark:hover:bg-slate-800">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </nav>

    {{-- Mobile menu --}}
    <div id="mobile-menu" class="hidden border-t border-slate-200 dark:border-slate-800 md:hidden">
        <ul class="space-y-1 px-6 py-4 text-sm font-medium">
            <li><a href="#about" class="block rounded-md px-3 py-2 text-slate-600 hover:bg-slate-200 dark:text-slate-300 dark:hover:bg-slate-800">About</a></li>
            <li><a href="#projects" class="block rounded-md px-3 py-2 text-slate-600 hover:bg-slate-200 dark:text-slate-300 dark:hover:bg-slate-800">Projects</a></li>
            <li><a href="#skills" class="block rounded-md px-3 py-2 text-slate-600 hover:bg-slate-200 dark:text-slate-300 dark:hover:bg-slate-800">Skills</a></li>
            <li><a href="#certifications" class="block rounded-md px-3 py-2 text-slate-600 hover:bg-slate-200 dark:text-slate-300 dark:hover:bg-slate-800">Certifications</a></li>
            <li><a href="#contact" class="block rounded-md px-3 py-2 text-slate-600 hover:bg-slate-200 dark:text-slate-300 dark:hover:bg-slate-800">Contact</a></li>
        </ul>
    </div>
</header>