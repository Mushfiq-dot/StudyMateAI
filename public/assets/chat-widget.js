(() => {
    'use strict';

    const root = document.getElementById('floating-widgets');
    if (!root) return;

    const appUrl = (path) => root.dataset.appUrl.replace(/\/$/, '') + '/' + path.replace(/^\//, '');
    const csrfToken = () => (document.querySelector('meta[name="csrf-token"]')?.content) || '';

    const toggleBtn = document.getElementById('fw-chat-toggle');
    const panel = document.getElementById('fw-chat-panel');
    const closeBtn = document.getElementById('fw-chat-close');
    const clearBtn = document.getElementById('fw-chat-clear');
    const messagesEl = document.getElementById('fw-chat-messages');
    const form = document.getElementById('fw-chat-form');
    const input = document.getElementById('fw-chat-input');
    const sendBtn = document.getElementById('fw-chat-send');

    let historyLoaded = false;
    let sending = false;

    const scrollToBottom = () => {
        messagesEl.scrollTop = messagesEl.scrollHeight;
    };

    const addMessage = (role, text) => {
        const bubble = document.createElement('div');
        bubble.className = 'fw-msg fw-msg-' + role;
        text.split(/\n{2,}/).forEach((para) => {
            const p = document.createElement('p');
            p.textContent = para;
            bubble.appendChild(p);
        });
        messagesEl.appendChild(bubble);
        scrollToBottom();
        return bubble;
    };

    const showTyping = () => {
        const bubble = document.createElement('div');
        bubble.className = 'fw-msg fw-msg-assistant fw-msg-typing';
        bubble.innerHTML = '<span></span><span></span><span></span>';
        messagesEl.appendChild(bubble);
        scrollToBottom();
        return bubble;
    };

    const loadHistory = async () => {
        if (historyLoaded) return;
        historyLoaded = true;

        try {
            const response = await fetch(appUrl('ai/chat_history.php'), { credentials: 'same-origin' });
            const data = await response.json();

            if (Array.isArray(data.messages) && data.messages.length) {
                messagesEl.innerHTML = '';
                data.messages.forEach((message) => addMessage(message.role, message.message_text));
            }
        } catch (error) {
            // Keep the default greeting if history can't be loaded.
        }
    };

    const openPanel = () => {
        panel.hidden = false;
        toggleBtn.classList.add('is-active');
        toggleBtn.setAttribute('aria-expanded', 'true');
        loadHistory();
        input.focus();
    };

    const closePanel = () => {
        panel.hidden = true;
        toggleBtn.classList.remove('is-active');
        toggleBtn.setAttribute('aria-expanded', 'false');
    };

    toggleBtn.addEventListener('click', () => {
        if (panel.hidden) {
            openPanel();
        } else {
            closePanel();
        }
    });

    closeBtn.addEventListener('click', closePanel);

    clearBtn.addEventListener('click', async () => {
        if (!window.confirm('Clear this conversation?')) return;

        try {
            await fetch(appUrl('ai/chat_history.php'), {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: { 'X-CSRF-Token': csrfToken() }
            });
        } catch (error) {
            // Ignore network errors on clear; UI still resets below.
        }

        messagesEl.innerHTML = '';
        addMessage('assistant', "Conversation cleared. What's next?");
    });

    input.addEventListener('input', () => {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 90) + 'px';
    });

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (sending) return;

        const message = input.value.trim();
        if (!message) return;

        addMessage('user', message);
        input.value = '';
        input.style.height = 'auto';
        sending = true;
        sendBtn.disabled = true;
        const typingBubble = showTyping();

        try {
            const response = await fetch(appUrl('ai/chat.php'), {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken()
                },
                body: JSON.stringify({ message })
            });

            const data = await response.json();
            typingBubble.remove();

            if (!response.ok || data.error) {
                addMessage('error', data.error || 'Study Buddy could not reply. Try again.');
            } else {
                addMessage('assistant', data.reply);
            }
        } catch (error) {
            typingBubble.remove();
            addMessage('error', 'Network error. Check your connection and try again.');
        } finally {
            sending = false;
            sendBtn.disabled = false;
        }
    });
})();
