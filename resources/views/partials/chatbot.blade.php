{{-- Ask anything (Alt + K) frosted overlay powered by POST /chat --}}
<div id="ask-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="ask-modal-title"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/55 p-4 backdrop-blur-sm">

    <div class="flex h-[34rem] max-h-[88vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-[var(--border)] bg-[var(--bg)] shadow-2xl">
        {{-- Header --}}
        <div class="flex items-center justify-between gap-3 border-b border-[var(--border)] px-5 py-3.5">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/profile.png') }}"
                     alt="Kenn Ignatius Apolinario"
                     width="34"
                     height="34"
                     class="h-8 w-8 rounded-full border border-[var(--border)] object-cover">
                <div>
                    <h2 id="ask-modal-title" class="font-pixel text-xs text-[var(--ink)]">Ask Kenn anything</h2>
                    <p class="mt-0.5 flex items-center gap-1.5 font-mono text-[11px] text-[var(--ink-muted)]">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                        Online · Press Esc to close
                    </p>
                </div>
            </div>

            <button type="button"
                    id="ask-modal-close"
                    aria-label="Close Ask anything dialog"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[var(--border)] text-[var(--ink)] transition-colors hover:bg-[var(--surface)]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Messages feed --}}
        <div id="chat-messages"
             aria-live="polite"
             class="flex-1 space-y-4 overflow-y-auto bg-[var(--surface)] px-5 py-4">
            <div class="flex items-start gap-2.5">
                <img src="{{ asset('images/profile.png') }}"
                     alt="Kenn"
                     width="24"
                     height="24"
                     class="mt-1 h-6 w-6 shrink-0 rounded-full border border-[var(--border)] object-cover">
                <div class="min-w-0">
                    <p class="font-mono text-[11px] text-[var(--ink-muted)]">Kenn</p>
                    <div class="mt-1 max-w-[24rem] rounded-xl rounded-tl-xs border border-[var(--border)] bg-[var(--bg)] px-3.5 py-2.5 text-sm leading-relaxed text-[var(--ink)]">
                        Hi! Ask me about my full-stack projects, IoT robotic car, tech stack, or OJT availability.
                    </div>
                    <p class="chat-timestamp mt-1 font-mono text-[10px] text-[var(--ink-muted)]"></p>
                </div>
            </div>

            {{-- Quick starter prompts --}}
            <div id="chat-starters" class="flex flex-wrap gap-1.5 pl-8">
                <button type="button" data-chat-prompt="Tell me about your ENVY e-commerce project."
                        class="rounded-md border border-[var(--border)] bg-[var(--bg)] px-2.5 py-1.5 font-mono text-[11px] text-[var(--ink-secondary)] transition-colors hover:border-[var(--border-strong)] hover:text-[var(--ink)]">
                    About ENVY
                </button>
                <button type="button" data-chat-prompt="What is your primary tech stack?"
                        class="rounded-md border border-[var(--border)] bg-[var(--bg)] px-2.5 py-1.5 font-mono text-[11px] text-[var(--ink-secondary)] transition-colors hover:border-[var(--border-strong)] hover:text-[var(--ink)]">
                    Tech stack
                </button>
                <button type="button" data-chat-prompt="Are you available for an OJT or internship?"
                        class="rounded-md border border-[var(--border)] bg-[var(--bg)] px-2.5 py-1.5 font-mono text-[11px] text-[var(--ink-secondary)] transition-colors hover:border-[var(--border-strong)] hover:text-[var(--ink)]">
                    OJT availability
                </button>
            </div>
        </div>

        {{-- Input form --}}
        <form id="chat-form" class="border-t border-[var(--border)] bg-[var(--bg)] p-3.5">
            <label for="chat-input" class="sr-only">Type your question for Kenn</label>
            <div class="flex items-center gap-2">
                <input id="chat-input"
                       type="text"
                       autocomplete="off"
                       placeholder="What do you want to ask?"
                       class="min-h-[44px] flex-1 rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3.5 py-2 text-sm text-[var(--ink)] placeholder:text-[var(--ink-muted)] focus:border-[var(--ink)]">
                <button id="chat-submit"
                        type="submit"
                        class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[var(--ink)] px-4 font-mono text-xs font-medium text-[var(--bg)] transition-opacity hover:opacity-85 disabled:opacity-45">
                    Send
                </button>
            </div>
        </form>
    </div>

    <script>
        window.chatbotAssets = {
            profilePhoto: "{{ asset('images/profile.png') }}"
        };
    </script>
</div>
