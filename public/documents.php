<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/app_layout.php';

$documentSort = (string) ($_GET['sort'] ?? 'newest');
$documentOrderBy = match ($documentSort) {
    'oldest' => 'd.uploaded_at ASC, d.document_id ASC',
    'name' => 'd.title ASC, d.document_id DESC',
    'course' => 'c.course_name ASC, d.uploaded_at DESC',
    'status' => 'd.processing_status ASC, d.uploaded_at DESC',
    default => 'd.uploaded_at DESC, d.document_id DESC'
};

$stmt = $pdo->prepare(
    'SELECT d.document_id, d.title, d.original_file_name, d.processing_status, d.uploaded_at,
            c.course_id, c.course_code, c.course_name
     FROM documents d
     INNER JOIN courses c ON c.course_id = d.course_id
     WHERE c.user_id = ?
     ORDER BY ' . $documentOrderBy
);
$stmt->execute([current_user_id()]);
$documents = $stmt->fetchAll();

$courseStmt = $pdo->prepare('SELECT course_id, course_code, course_name FROM courses WHERE user_id = ? ORDER BY course_name');
$courseStmt->execute([current_user_id()]);
$courses = $courseStmt->fetchAll();

app_layout_start('Documents', 'documents', ['documents.css']);
?>

<section class="dashboard-hero">
    <div><span class="eyebrow">Study materials</span><h1>Documents</h1><p>Manage your uploaded PDFs and open them to use AI study tools.</p></div>
    <?php if ($courses): ?><a class="button coral-button" href="<?= e(app_url('public/upload.php?course_id=' . $courses[0]['course_id'])) ?>"><i data-lucide="upload"></i> Upload document</a><?php endif; ?>
</section>

<?php if (!$courses): ?>
    <div class="empty-state card"><h3>Create a course first</h3><p class="muted">Documents must belong to a course.</p><a class="button dark" href="<?= e(app_url('public/course.php')) ?>">Create course</a></div>
<?php elseif (!$documents): ?>
    <div class="empty-state card"><h3>No documents yet</h3><p class="muted">Upload a PDF to activate summaries, flashcards, and quizzes.</p><a class="button dark" href="<?= e(app_url('public/upload.php?course_id=' . $courses[0]['course_id'])) ?>">Upload PDF</a></div>
<?php else: ?>
    <section class="panel">
        <div class="section-header">
            <div><span class="eyebrow">Your library</span><h2><?= e(count($documents)) ?> document<?= count($documents) === 1 ? '' : 's' ?></h2></div>
            <form method="get" class="sort-form">
                <label for="document-list-sort">Sort</label>
                <select id="document-list-sort" name="sort">
                    <option value="newest" <?= $documentSort === 'newest' ? 'selected' : '' ?>>Newest</option>
                    <option value="oldest" <?= $documentSort === 'oldest' ? 'selected' : '' ?>>Oldest</option>
                    <option value="name" <?= $documentSort === 'name' ? 'selected' : '' ?>>Name</option>
                    <option value="course" <?= $documentSort === 'course' ? 'selected' : '' ?>>Course</option>
                    <option value="status" <?= $documentSort === 'status' ? 'selected' : '' ?>>Status</option>
                </select>
                <button class="button quiet" type="submit">Apply</button>
            </form>
            <span class="muted">Select one to continue</span>
        </div>
        <div class="list-card">
            <?php foreach ($documents as $document): ?>
                <a class="list-row" href="<?= e(app_url('public/document.php?document_id=' . $document['document_id'])) ?>">
                    <span class="file-icon">PDF</span>
                    <span class="list-main"><strong><?= e($document['title']) ?></strong><small><?= e($document['course_code']) ?> · <?= e($document['original_file_name']) ?> · <?= e($document['uploaded_at']) ?></small></span>
                    <span class="status status-<?= e($document['processing_status']) ?>"><?= e($document['processing_status']) ?></span>
                    <i data-lucide="arrow-right"></i>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php app_layout_end(); ?>
