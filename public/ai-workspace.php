<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/app_layout.php';

$stmt = $pdo->prepare(
    "SELECT d.document_id, d.title, d.processing_status, c.course_code, c.course_name,
            (SELECT COUNT(*) FROM ai_summaries s WHERE s.document_id = d.document_id AND s.generation_status = 'completed') AS summary_count,
            (SELECT COUNT(*) FROM document_chunks ch WHERE ch.document_id = d.document_id) AS chunk_count
     FROM documents d
     INNER JOIN courses c ON c.course_id = d.course_id
     WHERE c.user_id = ? AND d.processing_status = 'processed'
     ORDER BY d.uploaded_at DESC"
);
$stmt->execute([current_user_id()]);
$documents = $stmt->fetchAll();

app_layout_start('AI Workspace', 'ai', ['ai-tutor.css']);
?>

<section class="dashboard-hero">
    <div><span class="eyebrow">Gemini study tools</span><h1>AI Workspace</h1><p>Select a document to generate a summary, flashcards, or a quiz. Add your Gemini key when you are ready.</p></div>
</section>

<?php if (!$documents): ?>
    <div class="empty-state card"><h3>Upload a document first</h3><p class="muted">AI tools need readable text from one of your PDFs.</p><a class="button dark" href="<?= e(app_url('public/course.php')) ?>">View courses</a></div>
<?php else: ?>
    <div class="card-grid">
        <?php foreach ($documents as $document): ?>
            <article class="course-card card">
                <span class="course-code"><?= e($document['course_code']) ?></span>
                <h3><?= e($document['title']) ?></h3>
                <p class="muted"><?= e($document['chunk_count']) ?> text chunks · <?= e($document['summary_count']) ?> <?= (int) $document['summary_count'] === 1 ? 'summary' : 'summaries' ?></p>
                <div class="button-row"><a class="button dark" href="<?= e(app_url('public/document.php?document_id=' . $document['document_id'])) ?>">Open document <i data-lucide="arrow-right"></i></a></div>
            </article>
        <?php endforeach; ?>
    </div>
    <section class="panel tool-section workspace-chat">
        <div class="section-header"><div><span class="eyebrow">Gemini Study Buddy</span><h2>Ask a study question</h2></div><i data-lucide="message-square-text"></i></div>
        <div class="ai-chat-shell">
            <div>
                <div class="workspace-chat-messages" id="workspaceChatMessages"><div class="workspace-message assistant">Choose a document and ask me about your study material.</div></div>
                <form class="workspace-chat-form" id="workspaceChatForm">
                    <textarea id="workspaceChatInput" placeholder="Ask a question…" maxlength="4000" required></textarea>
                    <button type="submit">Send</button>
                </form>
            </div>
            <div class="card"><label class="page-label" for="workspaceDocument">Source document</label><select id="workspaceDocument" class="stacked-form" style="margin-top:10px;padding:12px;border:1px solid var(--line);border-radius:10px;background:var(--surface);color:var(--ink)"><option value="">General StudyMate chat</option><?php foreach ($documents as $document): ?><option value="<?= e($document['document_id']) ?>"><?= e($document['title']) ?></option><?php endforeach; ?></select><p class="muted" style="margin-top:14px;font-size:11px">Your selected document text will be used as context after the Gemini key is configured.</p></div>
        </div>
    </section>
<?php endif; ?>

<?php app_layout_end(['workspace-chat.js']); ?>
