<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/friend_layout.php';

$documentId = filter_input(INPUT_GET, 'document_id', FILTER_VALIDATE_INT);
if (!$documentId) {
    redirect('public/documents.php');
}

$stmt = $pdo->prepare(
    'SELECT d.document_id, d.title, d.original_file_name, d.file_size_bytes,
            d.processing_status, d.uploaded_at, c.course_id, c.course_code, c.course_name
     FROM documents d INNER JOIN courses c ON c.course_id = d.course_id
     WHERE d.document_id = ? AND c.user_id = ? LIMIT 1'
);
$stmt->execute([$documentId, current_user_id()]);
$document = $stmt->fetch();

if (!$document) {
    http_response_code(404);
    exit('Document not found.');
}

$chunkStmt = $pdo->prepare('SELECT COUNT(*) FROM document_chunks WHERE document_id = ?');
$chunkStmt->execute([$documentId]);
$chunkCount = (int) $chunkStmt->fetchColumn();

$summaryStmt = $pdo->prepare(
    "SELECT summary_text, model_name, generated_at
     FROM ai_summaries WHERE document_id = ? AND generation_status = 'completed'
     ORDER BY generated_at DESC LIMIT 1"
);
$summaryStmt->execute([$documentId]);
$summary = $summaryStmt->fetch();

$cardStmt = $pdo->prepare('SELECT COUNT(*) FROM flashcards WHERE document_id = ? AND is_active = 1');
$cardStmt->execute([$documentId]);
$flashcardCount = (int) $cardStmt->fetchColumn();

$quizStmt = $pdo->prepare(
    'SELECT q.quiz_id, q.title, q.difficulty, q.created_at, COUNT(qq.quiz_question_id) AS question_count
     FROM quizzes q LEFT JOIN quiz_questions qq ON qq.quiz_id = q.quiz_id
     WHERE q.document_id = ? GROUP BY q.quiz_id, q.title, q.difficulty, q.created_at ORDER BY q.created_at DESC'
);
$quizStmt->execute([$documentId]);
$quizzes = $quizStmt->fetchAll();

friend_start($document['title'], 'documents', ['documents.css', 'markdown.css']);
?>

<section class="dashboard-hero">
    <div>
        <a class="back-link" href="<?= e(app_url('public/course.php?course_id=' . $document['course_id'])) ?>">← <?= e($document['course_name']) ?></a>
        <span class="eyebrow"><?= e($document['course_code']) ?></span>
        <h1><?= e($document['title']) ?></h1>
        <p><?= e($document['original_file_name']) ?> · <?= e(number_format(((int) $document['file_size_bytes']) / 1024, 1)) ?> KB</p>
    </div>
        <div class="button-row">
            <span class="status status-<?= e($document['processing_status']) ?>"><?= e($document['processing_status']) ?></span>
            <a class="button quiet" href="<?= e(app_url('documents/download.php?document_id=' . $documentId)) ?>">Download PDF</a>
            <form method="post" action="<?= e(app_url('documents/delete.php')) ?>" onsubmit="return confirm('Delete this document and its summaries, flashcards, and quizzes?');">
                <?= csrf_field() ?><input type="hidden" name="document_id" value="<?= e($documentId) ?>">
                <button class="button quiet" type="submit">Delete</button>
            </form>
        </div>
</section>

<div class="two-column-layout">
    <section class="panel">
        <div class="section-header"><div><span class="eyebrow">Document source</span><h2><?= e($chunkCount) ?> text chunks</h2></div><i data-lucide="file-text"></i></div>
        <p class="muted">Your PDF text is stored in the database and can be used by the AI study tools.</p>
        <form method="post" action="<?= e(app_url('ai/generate_summary.php')) ?>" class="button-row" data-loading-text="Summarizing…">
            <?= csrf_field() ?><input type="hidden" name="document_id" value="<?= e($documentId) ?>">
            <button class="button coral-button" type="submit"><span class="button-label">Generate AI summary</span><i data-lucide="sparkles"></i></button>
        </form>
    </section>

    <section class="panel summary-card">
        <div class="section-header"><div><span class="eyebrow">Latest output</span><h2>Summary</h2></div><?php if ($summary): ?><small class="muted"><?= e($summary['model_name'] ?: 'Gemini') ?></small><?php endif; ?></div>
        <?php if ($summary): ?><div class="summary-text summary-markdown">
            <?= render_markdown($summary['summary_text']) ?>
        </div><?php else: ?><p class="friend-note">No summary yet. Add your Gemini API key, then generate one.</p><?php endif; ?>
    </section>
</div>

<section class="tool-section">
    <div class="section-header"><div><span class="eyebrow">Active learning</span><h2>Practice this document</h2></div></div>
    <div class="tool-actions">
        <article class="card tool-card"><span class="eyebrow">Recall</span><h3>Flashcards</h3><p class="muted"><?= e($flashcardCount) ?> active cards ready.</p><div class="button-row"><a class="button quiet" href="<?= e(app_url('public/flashcards.php?document_id=' . $documentId)) ?>">View cards</a><form method="post" action="<?= e(app_url('ai/generate_flashcards.php')) ?>" data-loading-text="Generating…"><?= csrf_field() ?><input type="hidden" name="document_id" value="<?= e($documentId) ?>"><button class="button dark" type="submit"><span class="button-label">Generate</span></button></form></div></article>
        <article class="card tool-card"><span class="eyebrow">Practice</span><h3>Quiz</h3><p class="muted">Generate multiple-choice questions from this document.</p><div class="button-row"><form method="post" action="<?= e(app_url('ai/generate_quiz.php')) ?>" data-loading-text="Building quiz…"><?= csrf_field() ?><input type="hidden" name="document_id" value="<?= e($documentId) ?>"><button class="button dark" type="submit"><span class="button-label">Generate quiz</span></button></form></div></article>
    </div>
</section>

<?php if ($quizzes): ?>
    <section class="panel tool-section"><div class="section-header"><div><span class="eyebrow">Saved practice</span><h2>Quizzes</h2></div></div><div class="list-card">
        <?php foreach ($quizzes as $quiz): ?><div class="list-row"><span class="file-icon">Q</span><a class="list-main list-link" href="<?= e(app_url('public/quiz.php?quiz_id=' . $quiz['quiz_id'])) ?>"><strong><?= e($quiz['title']) ?></strong><small><?= e($quiz['question_count']) ?> questions · <?= e($quiz['difficulty'] ?: 'mixed') ?></small></a><form method="post" action="<?= e(app_url('quiz/delete.php')) ?>" onsubmit="return confirm('Delete this quiz and all its attempts?');"><?= csrf_field() ?><input type="hidden" name="quiz_id" value="<?= e($quiz['quiz_id']) ?>"><button class="button quiet danger" type="submit">Delete</button></form></div><?php endforeach; ?>
    </div></section>
<?php endif; ?>

<?php friend_end(); ?>
