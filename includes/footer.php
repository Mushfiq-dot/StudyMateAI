</main>
<footer class="site-footer">
    <p>StudyMate AI · built for focused studying</p>
</footer>

<?php if ($loggedIn ?? false): ?>
<div id="floating-widgets" data-app-url="<?= e(app_url('')) ?>" data-csrf-token="<?= e(csrf_token()) ?>">
    <div class="fw-buttons">
        <button type="button" class="fw-fab fw-fab-primary" id="fw-chat-toggle" aria-label="Open Study Buddy chat" aria-expanded="false">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
        </button>
    </div>

    <section class="fw-panel" id="fw-chat-panel" hidden aria-label="Study Buddy chat">
        <header class="fw-panel-header">
            <span>Study Buddy <small>Gemini-powered</small></span>
            <div class="fw-panel-actions">
                <button type="button" id="fw-chat-clear" title="Clear conversation">Clear</button>
                <button type="button" id="fw-chat-close" aria-label="Close chat">&times;</button>
            </div>
        </header>
        <div class="fw-chat-messages" id="fw-chat-messages">
            <div class="fw-msg fw-msg-assistant">
                <p>Hi! I'm Study Buddy. Ask me to explain a concept, quiz you, or help plan your study session.</p>
            </div>
        </div>
        <form id="fw-chat-form" class="fw-chat-form">
            <textarea id="fw-chat-input" rows="1" placeholder="Ask Study Buddy anything…" maxlength="4000" required></textarea>
            <button type="submit" id="fw-chat-send" aria-label="Send message">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4 20-7z"/></svg>
            </button>
        </form>
    </section>

</div>
<?php endif; ?>

<script src="<?= e(app_url('public/assets/app.js')) ?>"></script>
<?php if ($loggedIn ?? false): ?>
<script src="<?= e(app_url('public/assets/chat-widget.js')) ?>"></script>
<?php endif; ?>
</body>
</html>
