document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('workspaceChatForm');
    const input = document.getElementById('workspaceChatInput');
    const messages = document.getElementById('workspaceChatMessages');
    const source = document.getElementById('workspaceDocument');
    if (!form || !input || !messages) return;

    const appUrl = (path) => (document.body.dataset.appUrl || '').replace(/\/$/, '') + '/' + path.replace(/^\//, '');

    const escapeHtml = (value) => String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');

    const formatAssistant = (text) => {
        let html = escapeHtml(text);
        html = html.replace(/^###?\s+(.+)$/gm, '<strong>$1</strong>');
        html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        html = html.replace(/`([^`]+)`/g, '<code>$1</code>');
        html = html.replace(/^[-*]\s+(.+)$/gm, '<li>$1</li>');
        html = html.replace(/(?:<li>.*<\/li>\n?)+/g, (list) => `<ul>${list}</ul>`);
        return html.split(/\n{2,}/).map((paragraph) => paragraph.trim() ? `<p>${paragraph.replace(/\n/g, '<br>')}</p>` : '').join('');
    };

    const addMessage = (role, text) => {
        const item = document.createElement('div');
        item.className = 'workspace-message ' + role;
        item.innerHTML = role === 'assistant' ? formatAssistant(text) : escapeHtml(text).replace(/\n/g, '<br>');
        messages.appendChild(item);
        messages.scrollTop = messages.scrollHeight;
    };

    const loadHistory = async () => {
        try {
            const response = await fetch(appUrl('ai/chat_history.php'), { credentials: 'same-origin' });
            const data = await response.json();
            if (Array.isArray(data.messages) && data.messages.length) {
                messages.innerHTML = '';
                data.messages.forEach((message) => addMessage(message.role, message.message_text));
            }
        } catch (error) {
            // The welcome message remains visible when history is unavailable.
        }
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const message = input.value.trim();
        if (!message) return;

        addMessage('user', message);
        input.value = '';
        const button = form.querySelector('button');
        if (button) button.disabled = true;

        try {
            const response = await fetch(appUrl('ai/chat.php'), {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({
                    message,
                    document_id: source?.value || null
                })
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.error || 'The AI request failed.');
            addMessage('assistant', data.reply || 'I could not create a reply.');
        } catch (error) {
            addMessage('error', error.message);
        } finally {
            if (button) button.disabled = false;
            input.focus();
        }
    });

    loadHistory();
});
