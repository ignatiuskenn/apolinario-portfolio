@php
    $certifications = [
        ['title' => 'Analysis for Business Systems', 'issuer' => 'University of Minnesota (Coursera)', 'image' => 'images/certifications/analysis-for-business-systems.png'],
        ['title' => 'Introduction to Data Analytics', 'issuer' => 'IBM (Coursera)', 'image' => 'images/certifications/intro-data-analytics.png'],
        ['title' => 'Introduction to Web Development with HTML, CSS, JavaScript', 'issuer' => 'IBM (Coursera)', 'image' => 'images/certifications/intro-web-development.png'],
        ['title' => 'Guided Website Development Project', 'issuer' => 'University of Washington (Coursera)', 'image' => 'images/certifications/guided-website-development.png'],
        ['title' => 'Interfacing with the Arduino', 'issuer' => 'University of California, Irvine (Coursera)', 'image' => 'images/certifications/interfacing-arduino.png'],
        ['title' => 'The Arduino Platform and C Programming', 'issuer' => 'University of California, Irvine (Coursera)', 'image' => 'images/certifications/arduino-platform-c.png'],
        
    ];
@endphp

<x-card id="certifications" title="Certifications" class="reveal lg:col-span-2">
    <p class="mb-4 text-sm text-slate-500 dark:text-slate-400">Tap a certification to view the certificate.</p>

    <ul class="space-y-4">
        @foreach ($certifications as $cert)
            <li class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <div class="min-w-0 flex-1">
                    <button type="button"
                        class="open-cert-modal flex w-full items-start justify-between gap-3 text-left text-sm font-medium text-slate-900 dark:text-white"
                        data-image="{{ asset($cert['image']) }}"
                        data-title="{{ $cert['title'] }}">
                        <span class="underline decoration-slate-300 underline-offset-4 transition hover:decoration-slate-900 dark:decoration-slate-600 dark:hover:decoration-white">{{ $cert['title'] }}</span>
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" />
                        </svg>
                    </button>
                    <p class="text-sm text-slate-500 dark:text-slate-400">{{ $cert['issuer'] }}</p>
                </div>
            </li>
        @endforeach
    </ul>

</x-card>

{{-- Certificate modal (shared by all certifications above) --}}
<div id="cert-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4">
    <div class="relative max-h-[90vh] max-w-3xl">
    
        <button type="button" id="close-cert-modal" aria-label="Close"
                class="absolute -top-10 right-0 text-white transition hover:text-slate-300">
            <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <img id="cert-modal-image" src="" alt="Certificate"
                class="max-h-[90vh] w-full rounded-lg object-contain shadow-2xl">
    </div>
</div>