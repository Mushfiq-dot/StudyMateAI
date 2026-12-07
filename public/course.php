<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/app_layout.php';

$courseId = filter_input(INPUT_GET, 'course_id', FILTER_VALIDATE_INT);
$courseSort = (string) ($_GET['sort'] ?? 'name');
$courseOrderBy = match ($courseSort) {
    'newest' => 'c.created_at DESC, c.course_id DESC',
    'oldest' => 'c.created_at ASC, c.course_id ASC',
    'documents' => 'document_count DESC, c.course_name ASC',
    default => 'c.course_name ASC, c.course_id DESC'
};
$documentSort = (string) ($_GET['doc_sort'] ?? 'newest');
$documentOrderBy = match ($documentSort) {
    'oldest' => 'uploaded_at ASC, document_id ASC',
    'name' => 'title ASC, document_id DESC',
    'status' => 'processing_status ASC, uploaded_at DESC',
    default => 'uploaded_at DESC, document_id DESC'
};
$course = null;
$documents = [];

if ($courseId) {
    $courseStmt = $pdo->prepare(
        'SELECT course_id, course_code, course_name, description, semester
         FROM courses WHERE course_id = ? AND user_id = ? LIMIT 1'
    );
    $courseStmt->execute([$courseId, current_user_id()]);
    $course = $courseStmt->fetch();

    if (!$course) {
        http_response_code(404);
        exit('Course not found.');
    }

    $documentStmt = $pdo->prepare(
        'SELECT document_id, title, original_file_name, processing_status, uploaded_at
         FROM documents WHERE course_id = ? ORDER BY ' . $documentOrderBy
    );
    $documentStmt->execute([$courseId]);
    $documents = $documentStmt->fetchAll();
}

$coursesStmt = $pdo->prepare(
    'SELECT c.course_id, c.course_code, c.course_name, c.description,
            COUNT(d.document_id) AS document_count, c.created_at
     FROM courses c LEFT JOIN documents d ON d.course_id = c.course_id
     WHERE c.user_id = ?
     GROUP BY c.course_id, c.course_code, c.course_name, c.description, c.created_at
     ORDER BY ' . $courseOrderBy
);
$coursesStmt->execute([current_user_id()]);
$courses = $coursesStmt->fetchAll();

app_layout_start($course ? $course['course_name'] : 'Courses', $course ? 'courses' : 'courses', ['courses.css']);
?>

<?php if ($course): ?>
    <section class="dashboard-hero">
        <div>
            <a class="back-link" href="<?= e(app_url('public/course.php')) ?>">← All courses</a>
            <span class="eyebrow"><?= e($course['course_code']) ?></span>
            <h1><?= e($course['course_name']) ?></h1>
            <p><?= e($course['description'] ?: 'Keep your study material together in this course.') ?></p>
        </div>
        <div class="button-row">
            <a class="button dark" href="<?= e(app_url('public/upload.php?course_id=' . $course['course_id'])) ?>"><i data-lucide="upload"></i> Upload notes</a>
            <a class="button quiet" href="<?= e(app_url('public/course-edit.php?course_id=' . $course['course_id'])) ?>">Edit course</a>
            <form method="post" action="<?= e(app_url('courses/delete.php')) ?>" onsubmit="return confirm('Delete this course and all its documents?');">
                <?= csrf_field() ?><input type="hidden" name="course_id" value="<?= e($course['course_id']) ?>">
                <button class="button quiet" type="submit">Delete</button>
            </form>
        </div>
    </section>

    <section class="panel">
        <div class="section-header">
            <div><span class="eyebrow">Course materials</span><h2>Documents</h2></div>
            <form method="get" class="sort-form">
                <input type="hidden" name="course_id" value="<?= e($course['course_id']) ?>">
                <label for="document-sort">Sort</label>
                <select id="document-sort" name="doc_sort">
                    <option value="newest" <?= $documentSort === 'newest' ? 'selected' : '' ?>>Newest</option>
                    <option value="oldest" <?= $documentSort === 'oldest' ? 'selected' : '' ?>>Oldest</option>
                    <option value="name" <?= $documentSort === 'name' ? 'selected' : '' ?>>Name</option>
                    <option value="status" <?= $documentSort === 'status' ? 'selected' : '' ?>>Status</option>
                </select>
                <button class="button quiet" type="submit">Apply</button>
            </form>
            <span class="muted"><?= e(count($documents)) ?> total</span>
        </div>
        <?php if (!$documents): ?>
            <div class="empty-state"><h3>No documents yet</h3><p class="muted">Upload your first PDF to activate summaries, flashcards, and quizzes.</p><a class="button dark" href="<?= e(app_url('public/upload.php?course_id=' . $course['course_id'])) ?>">Upload PDF</a></div>
        <?php else: ?>
            <div class="list-card">
                <?php foreach ($documents as $document): ?>
                    <a class="list-row" href="<?= e(app_url('public/document.php?document_id=' . $document['document_id'])) ?>">
                        <span class="file-icon">PDF</span>
                        <span class="list-main"><strong><?= e($document['title']) ?></strong><small><?= e($document['original_file_name']) ?> · <?= e($document['uploaded_at']) ?></small></span>
                        <span class="status status-<?= e($document['processing_status']) ?>"><?= e($document['processing_status']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php else: ?>
    <section class="dashboard-hero">
        <div><span class="eyebrow">Academic workspace</span><h1>Your courses</h1><p>Organize subjects, documents, quizzes, flashcards, and progress in one place.</p></div>
    </section>

    <div class="two-column-layout">
        <section>
            <form method="get" class="sort-form list-sort-form">
                <label for="course-sort">Sort courses</label>
                <select id="course-sort" name="sort">
                    <option value="name" <?= $courseSort === 'name' ? 'selected' : '' ?>>Name</option>
                    <option value="newest" <?= $courseSort === 'newest' ? 'selected' : '' ?>>Newest</option>
                    <option value="oldest" <?= $courseSort === 'oldest' ? 'selected' : '' ?>>Oldest</option>
                    <option value="documents" <?= $courseSort === 'documents' ? 'selected' : '' ?>>Most documents</option>
                </select>
                <button class="button quiet" type="submit">Apply</button>
            </form>
            <?php if (!$courses): ?>
                <div class="empty-state card"><h3>No courses yet</h3><p class="muted">Create your first course using the form.</p></div>
            <?php else: ?>
                <div class="card-grid">
                    <?php foreach ($courses as $item): ?>
                        <a class="course-card card" href="<?= e(app_url('public/course.php?course_id=' . $item['course_id'])) ?>">
                            <span class="course-code"><?= e($item['course_code']) ?></span>
                            <h3><?= e($item['course_name']) ?></h3>
                            <p class="muted"><?= e($item['description'] ?: 'No description yet.') ?></p>
                            <span class="card-meta"><?= e($item['document_count']) ?> material<?= (int) $item['document_count'] === 1 ? '' : 's' ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="card form-card">
            <span class="eyebrow">Course management</span>
            <h2>Create a course</h2>
            <form method="post" action="<?= e(app_url('courses/create.php')) ?>" class="stacked-form">
                <?= csrf_field() ?>
                <label for="course_code">Course code</label>
                <input id="course_code" name="course_code" placeholder="CSE311" required>
                <label for="course_name">Course name</label>
                <input id="course_name" name="course_name" placeholder="Database Systems" required>
                <label for="semester">Semester</label>
                <input id="semester" name="semester" placeholder="Summer 2026">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" placeholder="What are you studying?"></textarea>
                <button class="button dark" type="submit">Create course <i data-lucide="arrow-right"></i></button>
            </form>
        </section>
    </div>
<?php endif; ?>

<?php app_layout_end(); ?>
