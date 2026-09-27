import './bootstrap';

// Reveal sections top to bottom on page load
window.addEventListener('load', () => {
    const sections = document.querySelectorAll('.reveal');
    const step = 120;

    sections.forEach((el, index) => {
        el.style.animationDelay = `${index * step}ms`;
        requestAnimationFrame(() => el.classList.add('reveal-visible'));
    });

    // Chat icon joins the same cascade, right after the last section.
    // The nudge follows shortly after the icon, so it looks like it pops out of it.
    const chatIcon = document.getElementById('chat-toggle');
    const chatNudge = document.getElementById('chat-nudge');

    const iconDelay = sections.length * step;
    const nudgeDelay = iconDelay + 10;

    if (chatIcon) {
        setTimeout(() => chatIcon.classList.add('reveal-visible'), iconDelay);
    }

    if (chatNudge) {
        setTimeout(() => chatNudge.classList.add('reveal-visible'), nudgeDelay);
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const button = document.getElementById('menu-button');
    const menu = document.getElementById('mobile-menu');

    if (!button || !menu) return;

    button.addEventListener('click', () => menu.classList.toggle('hidden'));

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => menu.classList.add('hidden'));
    });
});

// Certificate modal
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('cert-modal');
    const modalImage = document.getElementById('cert-modal-image');
    const closeBtn = document.getElementById('close-cert-modal');
    const triggers = document.querySelectorAll('.open-cert-modal');

    if (!modal || !modalImage || !closeBtn || triggers.length === 0) return;

    const open = (imageSrc, title) => {
        modalImage.src = imageSrc;
        modalImage.alt = title;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        modalImage.src = ''; // stop loading/showing the old image while hidden
    };

    triggers.forEach((btn) => {
        btn.addEventListener('click', () => open(btn.dataset.image, btn.dataset.title));
    });

    closeBtn.addEventListener('click', close);

    modal.addEventListener('click', (e) => {
        if (e.target === modal) close();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') close();
    });
});

// Full setup modal
document.addEventListener('DOMContentLoaded', () => {
    const openBtn = document.getElementById('open-setup-modal');
    const closeBtn = document.getElementById('close-setup-modal');
    const modal = document.getElementById('setup-modal');

    if (!openBtn || !closeBtn || !modal) return;

    const open = () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    openBtn.addEventListener('click', open);
    closeBtn.addEventListener('click', close);

    // click outside the image closes it
    modal.addEventListener('click', (e) => {
        if (e.target === modal) close();
    });

    // Esc key closes it
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') close();
    });
});

// Chatbot widget
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('chat-toggle');
    const minimizeBtn = document.getElementById('chat-minimize');
    const closeBtn = document.getElementById('chat-close');
    const chatWindow = document.getElementById('chat-window');
    const messagesEl = document.getElementById('chat-messages');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('chat-input');

    if (!toggleBtn || !chatWindow || !form || !input) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    let history = []; // { role: 'user' | 'model', text: string }
    let isSending = false;

    function formatTime() {
        return new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    function openChat() {
        chatWindow.classList.remove('hidden');
        chatWindow.classList.add('flex');
        toggleBtn.classList.add('hidden');
        document.getElementById('chat-nudge')?.classList.add('hidden');
        input.focus();
    }

    function closeChat() {
        chatWindow.classList.add('hidden');
        chatWindow.classList.remove('flex');
        toggleBtn.classList.remove('hidden');
    }

    toggleBtn.addEventListener('click', openChat);
    minimizeBtn.addEventListener('click', closeChat);
    closeBtn.addEventListener('click', closeChat);

    // Fill in the timestamp on the initial greeting message
    document.querySelectorAll('.chat-timestamp').forEach((el) => {
        el.textContent = formatTime();
    });

    function addMessage(text, role) {
        const wrapper = document.createElement('div');

        const bubble = document.createElement('div');
        const timestamp = document.createElement('p');
        timestamp.textContent = formatTime();

        if (role === 'user') {
            wrapper.className = 'flex justify-end';

            const inner = document.createElement('div');
            bubble.className = 'max-w-[13rem] w-fit ml-auto rounded-2xl rounded-tr-sm bg-slate-900 px-3 py-2 text-sm text-white shadow-sm';
            bubble.textContent = text;
            timestamp.className = 'mt-1 text-right text-[11px] text-slate-400 dark:text-slate-500';

            inner.appendChild(bubble);
            inner.appendChild(timestamp);
            wrapper.appendChild(inner);

        } else {
            wrapper.className = 'flex items-start gap-2';

            const avatar = document.createElement('img');
            avatar.src = window.chatbotAssets.profilePhoto;
            avatar.alt = 'Kenn';
            avatar.className = 'mt-1 h-6 w-6 shrink-0 rounded-full object-cover';

            const inner = document.createElement('div');
            const name = document.createElement('p');
            name.className = 'text-xs font-medium text-slate-500 dark:text-slate-400';
            name.textContent = 'Kenn Ignatius Apolinario';

            bubble.className = 'mt-1 max-w-[13rem] rounded-2xl rounded-tl-sm bg-white px-3 py-2 text-sm text-slate-700 shadow-sm dark:bg-slate-800 dark:text-slate-200';
            bubble.textContent = text;
            timestamp.className = 'mt-1 text-[11px] text-slate-400 dark:text-slate-500';

            inner.appendChild(name);
            inner.appendChild(bubble);
            inner.appendChild(timestamp);

            wrapper.appendChild(avatar);
            wrapper.appendChild(inner);
        }

        messagesEl.appendChild(wrapper);
        messagesEl.scrollTop = messagesEl.scrollHeight;
        return wrapper;
    }

    function addTypingIndicator() {
        const wrapper = document.createElement('div');
        wrapper.id = 'typing-indicator';
        wrapper.className = 'flex items-start gap-2';

        const avatar = document.createElement('img');
        avatar.src = window.chatbotAssets.profilePhoto;
        avatar.alt = 'Kenn';
        avatar.className = 'mt-1 h-6 w-6 shrink-0 rounded-full object-cover';

        const bubble = document.createElement('div');
        bubble.className = 'mt-5 flex items-center gap-1 rounded-2xl rounded-tl-sm bg-white px-3 py-2 shadow-sm dark:bg-slate-800';
        bubble.innerHTML = `
            <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-slate-400 [animation-delay:-0.3s]"></span>
            <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-slate-400 [animation-delay:-0.15s]"></span>
            <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-slate-400"></span>`;

        wrapper.appendChild(avatar);
        wrapper.appendChild(bubble);

        messagesEl.appendChild(wrapper);
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function removeTypingIndicator() {
        document.getElementById('typing-indicator')?.remove();
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const message = input.value.trim();
        if (!message || isSending) return;

        isSending = true;
        input.value = '';
        addMessage(message, 'user');
        addTypingIndicator();

        try {
            const response = await fetch('/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message, history }),
            });

            const data = await response.json();
            removeTypingIndicator();

            if (!response.ok) {
                addMessage(data.error || 'Something went wrong. Please try again.', 'model');
                isSending = false;
                return;
            }

            addMessage(data.reply, 'model');

            history.push({ role: 'user', text: message });
            history.push({ role: 'model', text: data.reply });

        } catch (err) {
            removeTypingIndicator();
            addMessage('Could not reach the server. Please check your connection.', 'model');
        }

        isSending = false;
    });
});

// Dark mode toggle
document.addEventListener('DOMContentLoaded', () => {
    const toggles = [document.getElementById('theme-toggle'), document.getElementById('theme-toggle-mobile')];
    const sunIcons = [document.getElementById('theme-icon-sun'), document.getElementById('theme-icon-sun-mobile')];
    const moonIcons = [document.getElementById('theme-icon-moon'), document.getElementById('theme-icon-moon-mobile')];

    function updateIcons() {
        const isDark = document.documentElement.classList.contains('dark');
        sunIcons.forEach(el => el?.classList.toggle('hidden', isDark));
        moonIcons.forEach(el => el?.classList.toggle('hidden', !isDark));
    }

    function toggleTheme() {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        updateIcons();
    }

    toggles.forEach(btn => btn?.addEventListener('click', toggleTheme));
    updateIcons();
});