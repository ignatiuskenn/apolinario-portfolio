import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Purposeful scroll reveal (MOTION 2)
    const revealEls = document.querySelectorAll('.reveal');
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('reveal-visible'));
    } else {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('reveal-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -32px 0px' }
        );
        revealEls.forEach((el) => revealObserver.observe(el));
    }

    // 2. Active sidebar section spy
    const sidebarLinks = Array.from(document.querySelectorAll('[data-nav-link]'));
    const sections = sidebarLinks
        .map((link) => document.getElementById(link.dataset.navLink))
        .filter(Boolean);

    function setActiveNav(id) {
        sidebarLinks.forEach((link) => {
            const isActive = link.dataset.navLink === id;
            link.classList.toggle('font-medium', isActive);
            link.classList.toggle('text-[var(--ink)]', isActive);
            link.classList.toggle('bg-[var(--surface)]', isActive);
            link.classList.toggle('text-[var(--ink-muted)]', !isActive);
            link.setAttribute('aria-current', isActive ? 'true' : 'false');
            const arrow = link.querySelector('.nav-arrow');
            if (arrow) {
                arrow.classList.toggle('opacity-100', isActive);
                arrow.classList.toggle('opacity-0', !isActive);
            }
        });
    }

    if (sections.length > 0 && 'IntersectionObserver' in window) {
        setActiveNav(sections[0].id);
        const navObserver = new IntersectionObserver(
            (entries) => {
                const visible = entries
                    .filter((e) => e.isIntersecting)
                    .sort((a, b) => b.intersectionRatio - a.intersectionRatio);
                if (visible[0]) {
                    setActiveNav(visible[0].target.id);
                }
            },
            { rootMargin: '-20% 0px -60% 0px', threshold: [0.1, 0.4, 0.7] }
        );
        sections.forEach((sec) => navObserver.observe(sec));
    }

    // 3. Three-way theme toggle (system / light / dark)
    const themeButtons = document.querySelectorAll('[data-theme-set]');
    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');

    function applyTheme(pref, animate = false) {
        const root = document.documentElement;
        if (animate && !prefersReducedMotion) {
            root.classList.add('theme-transition');
            window.setTimeout(() => root.classList.remove('theme-transition'), 300);
        }

        const useDark = pref === 'dark' || (pref === 'system' && mediaQuery.matches);
        root.classList.toggle('dark', useDark);
        root.dataset.themePref = pref;
        localStorage.setItem('theme', pref);

        themeButtons.forEach((btn) => {
            const selected = btn.dataset.themeSet === pref;
            btn.setAttribute('aria-pressed', selected ? 'true' : 'false');
            btn.classList.toggle('bg-[var(--bg)]', selected);
            btn.classList.toggle('text-[var(--ink)]', selected);
            btn.classList.toggle('shadow-xs', selected);
            btn.classList.toggle('text-[var(--ink-muted)]', !selected);
        });
    }

    const initialTheme = localStorage.getItem('theme') || 'system';
    applyTheme(initialTheme, false);

    themeButtons.forEach((btn) => {
        btn.addEventListener('click', () => applyTheme(btn.dataset.themeSet, true));
    });

    mediaQuery.addEventListener('change', () => {
        if ((localStorage.getItem('theme') || 'system') === 'system') {
            applyTheme('system', false);
        }
    });

    // 4. Mobile slide-over navigation drawer
    const menuBtn = document.getElementById('menu-button');
    const drawer = document.getElementById('mobile-drawer');
    const drawerBackdrop = document.getElementById('mobile-drawer-backdrop');
    const drawerClose = document.getElementById('mobile-drawer-close');

    function openDrawer() {
        if (!drawer || !menuBtn) return;
        drawer.classList.remove('hidden');
        menuBtn.setAttribute('aria-expanded', 'true');
        document.body.classList.add('overflow-hidden');
        drawerClose?.focus();
    }

    function closeDrawer(restoreFocus = true) {
        if (!drawer || !menuBtn || drawer.classList.contains('hidden')) return;
        drawer.classList.add('hidden');
        menuBtn.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('overflow-hidden');
        if (restoreFocus) menuBtn.focus();
    }

    menuBtn?.addEventListener('click', openDrawer);
    drawerClose?.addEventListener('click', () => closeDrawer(true));
    drawerBackdrop?.addEventListener('click', () => closeDrawer(true));
    drawer?.querySelectorAll('.mobile-nav-link').forEach((link) => {
        link.addEventListener('click', () => closeDrawer(false));
    });

    // 5. Project category filter
    const filterButtons = document.querySelectorAll('[data-project-filter]');
    const projectCards = document.querySelectorAll('[data-project-card]');

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.projectFilter;
            filterButtons.forEach((b) => {
                const active = b === btn;
                b.setAttribute('aria-pressed', active ? 'true' : 'false');
                b.classList.toggle('border-[var(--ink)]', active);
                b.classList.toggle('bg-[var(--ink)]', active);
                b.classList.toggle('text-[var(--bg)]', active);
                b.classList.toggle('border-[var(--border)]', !active);
                b.classList.toggle('bg-[var(--surface)]', !active);
                b.classList.toggle('text-[var(--ink-muted)]', !active);
            });

            projectCards.forEach((card) => {
                const match = target === 'all' || card.dataset.category === target;
                card.classList.toggle('hidden', !match);
            });
        });
    });

    // 6. Certificate preview modal
    const certModal = document.getElementById('cert-modal');
    const certModalImg = document.getElementById('cert-modal-image');
    const certModalTitle = document.getElementById('cert-modal-title');
    const closeCertBtn = document.getElementById('close-cert-modal');
    let lastCertTrigger = null;

    function openCertModal(trigger) {
        if (!certModal || !certModalImg) return;
        lastCertTrigger = trigger;
        certModalImg.src = trigger.dataset.image;
        certModalImg.alt = trigger.dataset.title;
        if (certModalTitle) certModalTitle.textContent = trigger.dataset.title;
        certModal.classList.remove('hidden');
        certModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        closeCertBtn?.focus();
    }

    function closeCertModal() {
        if (!certModal || certModal.classList.contains('hidden')) return;
        certModal.classList.add('hidden');
        certModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        if (certModalImg) certModalImg.src = '';
        lastCertTrigger?.focus();
    }

    document.querySelectorAll('.open-cert-modal').forEach((btn) => {
        btn.addEventListener('click', () => openCertModal(btn));
    });
    closeCertBtn?.addEventListener('click', closeCertModal);
    certModal?.addEventListener('click', (e) => {
        if (e.target === certModal) closeCertModal();
    });

    // 7. Full desk setup modal
    const setupModal = document.getElementById('setup-modal');
    const openSetupBtn = document.getElementById('open-setup-modal');
    const closeSetupBtn = document.getElementById('close-setup-modal');

    function openSetupModal() {
        if (!setupModal) return;
        setupModal.classList.remove('hidden');
        setupModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        closeSetupBtn?.focus();
    }

    function closeSetupModal() {
        if (!setupModal || setupModal.classList.contains('hidden')) return;
        setupModal.classList.add('hidden');
        setupModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        openSetupBtn?.focus();
    }

    openSetupBtn?.addEventListener('click', openSetupModal);
    closeSetupBtn?.addEventListener('click', closeSetupModal);
    setupModal?.addEventListener('click', (e) => {
        if (e.target === setupModal) closeSetupModal();
    });

    // 8. Gallery reel pause/play control (R-39)
    const galleryToggle = document.getElementById('gallery-toggle');
    const galleryTrack = document.getElementById('gallery-track');
    galleryToggle?.addEventListener('click', () => {
        const paused = galleryTrack?.classList.toggle('is-paused');
        galleryToggle.setAttribute('aria-pressed', paused ? 'true' : 'false');
        galleryToggle.textContent = paused ? 'Resume reel' : 'Pause reel';
    });

    // 9. Ask anything (Alt + K) modal & Gemini chat
    const askModal = document.getElementById('ask-modal');
    const askCloseBtn = document.getElementById('ask-modal-close');
    const askTriggers = document.querySelectorAll('[data-open-ask]');
    const messagesEl = document.getElementById('chat-messages');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('chat-input');
    const submitBtn = document.getElementById('chat-submit');
    const starters = document.getElementById('chat-starters');
    let lastAskTrigger = null;
    let history = [];
    let isSending = false;

    function formatTime() {
        return new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    document.querySelectorAll('.chat-timestamp').forEach((el) => {
        el.textContent = formatTime();
    });

    function openAskModal(trigger = null) {
        if (!askModal) return;
        closeDrawer(false);
        lastAskTrigger = trigger || document.activeElement;
        askModal.classList.remove('hidden');
        askModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        input?.focus();
    }

    function closeAskModal() {
        if (!askModal || askModal.classList.contains('hidden')) return;
        askModal.classList.add('hidden');
        askModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        if (lastAskTrigger instanceof HTMLElement) lastAskTrigger.focus();
    }

    askTriggers.forEach((btn) => {
        btn.addEventListener('click', () => openAskModal(btn));
    });
    askCloseBtn?.addEventListener('click', closeAskModal);
    askModal?.addEventListener('click', (e) => {
        if (e.target === askModal) closeAskModal();
    });

    // Global keyboard shortcuts: Alt+K opens Ask anything, Escape closes active dialog
    document.addEventListener('keydown', (e) => {
        if (e.altKey && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            if (askModal?.classList.contains('hidden')) {
                openAskModal();
            } else {
                closeAskModal();
            }
            return;
        }

        if (e.key === 'Escape') {
            closeAskModal();
            closeCertModal();
            closeSetupModal();
            closeDrawer(true);
        }
    });

    function addMessage(text, role, isError = false) {
        if (!messagesEl) return;
        const wrapper = document.createElement('div');
        const bubble = document.createElement('div');
        const timestamp = document.createElement('p');
        timestamp.textContent = formatTime();

        if (role === 'user') {
            wrapper.className = 'flex justify-end';
            const inner = document.createElement('div');
            bubble.className = 'ml-auto w-fit max-w-[20rem] rounded-xl rounded-tr-xs bg-[var(--ink)] px-3.5 py-2.5 text-sm text-[var(--bg)]';
            bubble.textContent = text;
            timestamp.className = 'mt-1 text-right font-mono text-[10px] text-[var(--ink-muted)]';
            inner.appendChild(bubble);
            inner.appendChild(timestamp);
            wrapper.appendChild(inner);
        } else {
            wrapper.className = 'flex items-start gap-2.5';
            const avatar = document.createElement('img');
            avatar.src = window.chatbotAssets?.profilePhoto || '';
            avatar.alt = 'Kenn';
            avatar.width = 24;
            avatar.height = 24;
            avatar.className = 'mt-1 h-6 w-6 shrink-0 rounded-full border border-[var(--border)] object-cover';

            const inner = document.createElement('div');
            inner.className = 'min-w-0';
            const name = document.createElement('p');
            name.className = 'font-mono text-[11px] text-[var(--ink-muted)]';
            name.textContent = isError ? 'Notice' : 'Kenn';

            bubble.className = isError
                ? 'mt-1 max-w-[24rem] rounded-xl rounded-tl-xs border border-red-500/40 bg-[var(--bg)] px-3.5 py-2.5 text-sm leading-relaxed text-[var(--ink)]'
                : 'mt-1 max-w-[24rem] rounded-xl rounded-tl-xs border border-[var(--border)] bg-[var(--bg)] px-3.5 py-2.5 text-sm leading-relaxed text-[var(--ink)]';
            bubble.textContent = text;
            timestamp.className = 'mt-1 font-mono text-[10px] text-[var(--ink-muted)]';

            inner.appendChild(name);
            inner.appendChild(bubble);
            inner.appendChild(timestamp);
            wrapper.appendChild(avatar);
            wrapper.appendChild(inner);
        }

        messagesEl.appendChild(wrapper);
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function addThinkingIndicator() {
        if (!messagesEl) return;
        const wrapper = document.createElement('div');
        wrapper.id = 'typing-indicator';
        wrapper.className = 'flex items-center gap-2.5 pl-8 font-mono text-xs text-[var(--ink-muted)]';
        wrapper.textContent = 'Thinking...';
        messagesEl.appendChild(wrapper);
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function removeThinkingIndicator() {
        document.getElementById('typing-indicator')?.remove();
    }

    async function sendPrompt(message) {
        const trimmed = message.trim();
        if (!trimmed || isSending) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        isSending = true;
        if (submitBtn) submitBtn.disabled = true;
        if (input) input.value = '';
        starters?.classList.add('hidden');

        addMessage(trimmed, 'user');
        addThinkingIndicator();

        try {
            const response = await fetch('/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message: trimmed, history }),
            });

            const data = await response.json();
            removeThinkingIndicator();

            if (!response.ok) {
                addMessage(data.error || 'Could not generate a reply. Please try again in a moment.', 'model', true);
            } else {
                addMessage(data.reply, 'model');
                history.push({ role: 'user', text: trimmed });
                history.push({ role: 'model', text: data.reply });
            }
        } catch {
            removeThinkingIndicator();
            addMessage('Could not reach the server. Please check your connection and try again.', 'model', true);
        } finally {
            isSending = false;
            if (submitBtn) submitBtn.disabled = false;
            input?.focus();
        }
    }

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (input) sendPrompt(input.value);
    });

    document.querySelectorAll('[data-chat-prompt]').forEach((btn) => {
        btn.addEventListener('click', () => sendPrompt(btn.dataset.chatPrompt || ''));
    });
});
