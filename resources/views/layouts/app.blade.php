<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <script>
        (function () {
            const saved = localStorage.getItem('theme') || 'system';
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (saved === 'system' && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
            document.documentElement.dataset.themePref = saved;
        })();
    </script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kenn Ignatius Apolinario | Full-Stack & IoT Developer')</title>
    <meta name="description" content="Portfolio of Kenn Ignatius P. Apolinario, BSIT Programming student building full-stack web applications, IoT systems, and AI-assisted software.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased">

    {{-- Skip link for keyboard navigation (R-32) --}}
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-md focus:bg-[var(--ink)] focus:px-4 focus:py-2 focus:font-mono focus:text-xs focus:text-[var(--bg)]">
        Skip to main content
    </a>

    @include('partials.navbar')

    <div class="relative min-h-screen lg:pl-60">
        {{-- Print-inspired corner halftone dot texture --}}
        <div aria-hidden="true" class="halftone-corner pointer-events-none fixed top-0 right-0 z-0 h-56 w-64 sm:h-72 sm:w-80"></div>

        <main id="main-content" class="relative z-10 mx-auto max-w-[780px] px-5 pt-24 pb-16 sm:px-8 lg:pt-14">
            @yield('content')
            @include('partials.footer')
        </main>
    </div>

    @include('partials.chatbot')

</body>
</html>
