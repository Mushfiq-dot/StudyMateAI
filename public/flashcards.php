<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/app_layout.php';

$documentId = filter_input(INPUT_GET, 'document_id', FILTER_VALIDATE_INT);
$cardSort = (string) ($_GET['sort'] ?? 'order');
$cardOrderBy = match ($cardSort) {
    'newest' => 'created_at DESC, flashcard_id DESC',
    'difficulty' => 'difficulty ASC, card_order ASC, flashcard_id ASC',
    'question' => 'front_text ASC, flashcard_id DESC',
    default => 'card_order ASC, flashcard_id ASC'
};
$documentStmt = $pdo->prepare(
    'SELECT d.document_id, d.title, c.course_id, c.course_code, c.course_name
     FROM documents d INNER JOIN courses c ON c.course_id = d.course_id
     WHERE d.document_id = ? AND c.user_id = ? LIMIT 1'
);
$documentStmt->execute([$documentId, current_user_id()]);
$document = $documentStmt->fetch();

if (!$document) {
    http_response_code(404);
    exit('Document not found.');
}

$cardStmt = $pdo->prepare(
    'SELECT flashcard_id, front_text, back_text, difficulty, card_order, created_at
     FROM flashcards WHERE document_id = ? AND is_active = 1 ORDER BY ' . $cardOrderBy
);
$cardStmt->execute([$documentId]);
$cards = $cardStmt->fetchAll();

app_layout_start('Flashcards', 'flashcards');
?>

<section class="dashboard-hero">
    <div><a class="back-link" href="<?= e(app_url('public/document.php?document_id=' . $documentId)) ?>">← <?= e($document['title']) ?></a><span class="eyebrow"><?= e($document['course_code']) ?></span><h1>Flashcards</h1><p>Review important concepts from this document.</p></div>
    <div class="button-row">
        <form method="get" class="sort-form"><input type="hidden" name="document_id" value="<?= e($documentId) ?>"><label for="flashcard-sort">Sort</label><select id="flashcard-sort" name="sort"><option value="order" <?= $cardSort === 'order' ? 'selected' : '' ?>>Study order</option><option value="newest" <?= $cardSort === 'newest' ? 'selected' : '' ?>>Newest</option><option value="difficulty" <?= $cardSort === 'difficulty' ? 'selected' : '' ?>>Difficulty</option><option value="question" <?= $cardSort === 'question' ? 'selected' : '' ?>>Question</option></select><button class="button quiet" type="submit">Apply</button></form>
        <form method="post" action="<?= e(app_url('ai/generate_flashcards.php')) ?>" data-loading-text="Generating…"><?= csrf_field() ?><input type="hidden" name="document_id" value="<?= e($documentId) ?>"><button class="button coral-button" type="submit"><span class="button-label">Generate more</span><i data-lucide="sparkles"></i></button></form>
    </div>
</section>

<?php if (!$cards): ?>
    <div class="empty-state card"><h3>No flashcards yet</h3><p class="muted">Generate flashcards from this document to begin revising.</p><form method="post" action="<?= e(app_url('ai/generate_flashcards.php')) ?>" data-loading-text="Generating…"><?= csrf_field() ?><input type="hidden" name="document_id" value="<?= e($documentId) ?>"><button class="button dark" type="submit"><span class="button-label">Generate flashcards</span></button></form></div>
<?php else: ?>
    <div class="flashcard-grid">
        <?php foreach ($cards as $card): ?>
            <details class="flashcard card"><summary><span class="flashcard-label">Question</span><strong><?= e($card['front_text']) ?></strong></summary><div class="flashcard-answer"><span class="flashcard-label">Answer</span><p><?= nl2br(e($card['back_text'])) ?></p><span class="status status-<?= e($card['difficulty'] ?: 'pending') ?>"><?= e($card['difficulty'] ?: 'mixed') ?></span><form method="post" action="<?= e(app_url('flashcards/delete.php')) ?>" class="delete-inline-form" onsubmit="return confirm('Delete this flashcard?');"><?= csrf_field() ?><input type="hidden" name="flashcard_id" value="<?= e($card['flashcard_id']) ?>"><button class="button quiet danger" type="submit">Delete flashcard</button></form></div></details>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php app_layout_end(); ?>
