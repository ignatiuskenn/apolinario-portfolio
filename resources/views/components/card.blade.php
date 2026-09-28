@props(['title'])

<section {{ $attributes->merge(['class' => 'scroll-mt-24 min-w-0 rounded-lg border border-slate-300 bg-white p-6 dark:border-slate-800 dark:bg-slate-900']) }}>
    <h2 class="mb-4 text-xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $title }}</h2>

    {{ $slot }}
</section>