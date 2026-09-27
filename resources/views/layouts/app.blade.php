<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>

    <script>
        if (localStorage.getItem('theme') === 'dark' ||
            (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kenn Ignatius Apolinario | Portfolio')</title>
    <meta name="description" content="Portfolio of Kenn Ignatius P. Apolinario, IT student and aspiring web and software developer.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased dark:bg-slate-950 dark:text-slate-200">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.chatbot')
    @include('partials.footer')

</body>
</html>