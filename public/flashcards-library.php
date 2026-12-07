<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/app_layout.php';

$cardLibrarySort = (string) ($_GET['sort'] ?? 'newest');
$cardLibraryOrderBy = match ($cardLibrarySort) {
    'oldest' => 'd.uploaded_at ASC, d.document_id ASC',
    'title' => 'd.title ASC, d.document_id DESC',
    'cards' => 'card_count DESC, d.title ASC',
    default => 'd.uploaded_at DESC, d.document_id DESC'
};

$stmt = $pdo->prepare(
    'SELECT d.document_id, d.title, c.course_code, COUNT(f.flashcard_id) AS card_count
     FROM documents d INNER JOIN courses c ON c.course_id = d.course_id
     LEFT JOIN flashcards f ON f.document_id = d.document_id AND f.is_active = 1
     WHERE c.user_id = ?
     GROUP BY d.document_id, d.title, c.course_code, d.uploaded_at
     ORDER BY ' . $cardLibraryOrderBy
);
$stmt->execute([current_user_id()]);
$documents = $stmt->fetchAll();

app_layout_start('Flashcards', 'flashcards');
?>

<section class="dashboard-hero"><div><span class="eyebrow">Revision workspace</span><h1>Flashcards</h1><p>Choose a document to review or generate flashcards.</p></div><form method="get" class="sort-form"><label for="flashcard-library-sort">Sort</label><select id="flashcard-library-sort" name="sort"><option value="newest" <?= $cardLibrarySort === 'newest' ? 'selected' : '' ?>>Newest</option><option value="oldest" <?= $cardLibrarySort === 'oldest' ? 'selected' : '' ?>>Oldest</option><option value="title" <?= $cardLibrarySort === 'title' ? 'selected' : '' ?>>Title</option><option value="cards" <?= $cardLibrarySort === 'cards' ? 'selected' : '' ?>>Most cards</option></select><button class="button quiet" type="submit">Apply</button></form></section>

<?php if (!$documents): ?><div class="empty-state card"><h3>No documents available</h3><p class="muted">Upload a document before creating flashcards.</p><a class="button dark" href="<?= e(app_url('public/course.php')) ?>">View courses</a></div><?php else: ?>
    <div class="card-grid">
        <?php foreach ($documents as $document): ?><article class="course-card card"><span class="course-code"><?= e($document['course_code']) ?></span><h3><?= e($document['title']) ?></h3><p class="muted"><?= e($document['card_count']) ?> active card<?= (int) $document['card_count'] === 1 ? '' : 's' ?></p><a class="button dark" href="<?= e(app_url('public/flashcards.php?document_id=' . $document['document_id'])) ?>">Open flashcards <i data-lucide="arrow-right"></i></a></article><?php endforeach; ?>
    </div>
<?php endif; ?>

<?php app_layout_end(); ?>
