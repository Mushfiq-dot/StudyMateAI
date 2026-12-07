<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/app_layout.php';

$courseId = filter_input(INPUT_GET, 'course_id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare(
    'SELECT course_id, course_code, course_name, description, semester
     FROM courses WHERE course_id = ? AND user_id = ? LIMIT 1'
);
$stmt->execute([$courseId, current_user_id()]);
$course = $stmt->fetch();

if (!$course) {
    http_response_code(404);
    exit('Course not found.');
}

app_layout_start('Edit course', 'courses', ['courses.css']);
?>

<section class="dashboard-hero">
    <div>
        <a class="back-link" href="<?= e(app_url('public/course.php?course_id=' . $course['course_id'])) ?>">← Back to course</a>
        <span class="eyebrow">Course management</span>
        <h1>Edit course</h1>
        <p>Keep the course information up to date.</p>
    </div>
</section>

<section class="card form-card narrow-shell">
    <form method="post" action="<?= e(app_url('courses/update.php')) ?>" class="stacked-form">
        <?= csrf_field() ?>
        <input type="hidden" name="course_id" value="<?= e($course['course_id']) ?>">
        <label for="course_code">Course code</label>
        <input id="course_code" name="course_code" value="<?= e($course['course_code']) ?>" maxlength="30" required>
        <label for="course_name">Course name</label>
        <input id="course_name" name="course_name" value="<?= e($course['course_name']) ?>" maxlength="150" required>
        <label for="semester">Semester</label>
        <input id="semester" name="semester" value="<?= e($course['semester']) ?>" maxlength="50">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" maxlength="5000"><?= e($course['description']) ?></textarea>
        <div class="button-row">
            <button class="button dark" type="submit">Save changes</button>
            <a class="button quiet" href="<?= e(app_url('public/course.php?course_id=' . $course['course_id'])) ?>">Cancel</a>
        </div>
    </form>
</section>

<?php app_layout_end(); ?>
