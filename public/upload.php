<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/app_layout.php';

$courseId = filter_input(INPUT_GET, 'course_id', FILTER_VALIDATE_INT);
if (!$courseId) {
    redirect('public/course.php');
}

$stmt = $pdo->prepare('SELECT course_id, course_code, course_name FROM courses WHERE course_id = ? AND user_id = ? LIMIT 1');
$stmt->execute([$courseId, current_user_id()]);
$course = $stmt->fetch();

if (!$course) {
    http_response_code(404);
    exit('Course not found.');
}

app_layout_start('Upload document', 'documents', ['upload-document.css']);
?>

<section class="dashboard-hero">
    <div>
        <a class="back-link" href="<?= e(app_url('public/course.php?course_id=' . $course['course_id'])) ?>">← <?= e($course['course_name']) ?></a>
        <span class="eyebrow">Add to <?= e($course['course_code']) ?></span>
        <h1>Upload study material</h1>
        <p>Upload a text-based PDF to create chunks for Gemini summaries, flashcards, and quizzes.</p>
    </div>
</section>

<section class="card form-card narrow-shell">
    <form method="post" action="<?= e(app_url('documents/upload_process.php')) ?>" enctype="multipart/form-data" class="stacked-form">
        <?= csrf_field() ?>
        <input type="hidden" name="course_id" value="<?= e($course['course_id']) ?>">
        <label for="pdf_file">PDF file</label>
        <input id="pdf_file" name="pdf_file" type="file" accept="application/pdf" required>
        <small class="muted">Maximum 10 MB. Scanned image PDFs need OCR and may not produce text.</small>
        <button class="button dark" type="submit" data-loading-text="Uploading…"><span class="button-label">Upload and process</span><i data-lucide="upload"></i></button>
    </form>
</section>

<?php app_layout_end(); ?>
