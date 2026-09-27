{{-- Attention-grabbing label --}}
<div id="chat-nudge"
     class="chat-reveal-nudge fixed bottom-9 right-24 z-40 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-lg dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
    Any Questions?
    
</div>

{{-- Floating toggle button (shown when chat is closed) --}}
<button id="chat-toggle" type="button" aria-label="Open chat"
        class="chat-reveal-icon fixed bottom-6 right-6 z-40 flex h-14 w-14 items-center justify-center rounded-full bg-slate-900 text-white shadow-lg transition hover:-translate-y-1 hover:bg-slate-800 hover:shadow-xl dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200">
    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm3.75 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm3.75 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
    </svg>
</button>

{{-- Chat window --}}
<div id="chat-window"
     class="fixed bottom-6 right-6 z-40 hidden h-[30rem] w-[22rem] max-w-[calc(100vw-3rem)] flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl dark:border-slate-700 dark:bg-slate-900">

    {{-- Header --}}
    <div class="flex items-center justify-between gap-2 border-b border-slate-200 bg-white px-4 py-3 dark:border-slate-700 dark:bg-slate-900">
        <div class="flex items-center gap-3">
            <div class="relative">
                <img src="{{ asset('images/profile.png') }}" alt="Kenn Ignatius Apolinario"
                     class="h-9 w-9 rounded-full object-cover">
                
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">Kenn Ignatius Apolinario</p>
                <p class="flex items-center gap-1 text-xs text-emerald-600 dark:text-emerald-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Online
                </p>
            </div>
        </div>

        <div class="flex items-center gap-1 text-slate-400 dark:text-slate-500">
            <button type="button" id="chat-minimize" aria-label="Minimize"
                    class="rounded-md p-1.5 transition hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-800 dark:hover:text-slate-300">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 9V4.5M9 9H4.5M9 9 3.75 3.75M15 9h4.5M15 9V4.5M15 9l5.25-5.25M9 15v4.5M9 15H4.5M9 15l-5.25 5.25M15 15h4.5M15 15v4.5m0-4.5 5.25 5.25" />
                </svg>
            </button>
            <button type="button" id="chat-close" aria-label="Close"
                    class="rounded-md p-1.5 transition hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-800 dark:hover:text-slate-300">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Messages --}}
    <div id="chat-messages" class="flex-1 space-y-4 overflow-y-auto bg-slate-50 px-4 py-4 dark:bg-slate-950">
        <div class="flex items-start gap-2">
            <img src="{{ asset('images/profile.png') }}" alt="Kenn"
                 class="mt-1 h-6 w-6 shrink-0 rounded-full object-cover">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Kenn Ignatius Apolinario</p>
                <div class="mt-1 max-w-[13rem] rounded-2xl rounded-tl-sm bg-white px-3 py-2 text-sm text-slate-700 shadow-sm dark:bg-slate-800 dark:text-slate-200">
                    Hello! I'm Kenn, an aspiring full stack web developer. How can I assist you today?
                </div>
                <p class="mt-1 text-[11px] text-slate-400 chat-timestamp dark:text-slate-500"></p>
            </div>
        </div>
    </div>

    {{-- Input --}}
    <form id="chat-form" class="flex items-center gap-2 border-t border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-900">
        <input id="chat-input" type="text" autocomplete="off" placeholder="Type a message..."
               class="flex-1 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:placeholder:text-slate-500 dark:focus:border-slate-500">
        <button type="submit" aria-label="Send"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-900 text-white transition hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.126A59.77 59.77 0 0 1 21.485 12 59.77 59.77 0 0 1 3.27 20.874L5.999 12Zm0 0h7.5" />
            </svg>
        </button>
    </form>

    <script>
        window.chatbotAssets = {
            profilePhoto: "{{ asset('images/profile.png') }}"
        };
    </script>
</div>