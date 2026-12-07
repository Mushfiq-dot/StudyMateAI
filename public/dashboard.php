<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/app_layout.php';

$userId = current_user_id();

$userStmt = $pdo->prepare('SELECT full_name FROM users WHERE user_id = ? LIMIT 1');
$userStmt->execute([$userId]);
$user = $userStmt->fetch();
$fullName = $user['full_name'] ?? ($_SESSION['full_name'] ?? 'student');

$courseStmt = $pdo->prepare(
    'SELECT c.course_id, c.course_code, c.course_name, c.description,
            COUNT(d.document_id) AS document_count, c.created_at
     FROM courses c
     LEFT JOIN documents d ON d.course_id = c.course_id
     WHERE c.user_id = ?
     GROUP BY c.course_id, c.course_code, c.course_name, c.description, c.created_at
     ORDER BY c.created_at DESC
     LIMIT 4'
);
$courseStmt->execute([$userId]);
$courses = $courseStmt->fetchAll();

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE user_id = ?');
$countStmt->execute([$userId]);
$courseCount = (int) $countStmt->fetchColumn();

$documentStmt = $pdo->prepare(
    'SELECT COUNT(*)
     FROM documents d INNER JOIN courses c ON c.course_id = d.course_id
     WHERE c.user_id = ?'
);
$documentStmt->execute([$userId]);
$documentCount = (int) $documentStmt->fetchColumn();

$flashcardStmt = $pdo->prepare(
    'SELECT COUNT(*)
     FROM flashcards f
     INNER JOIN documents d ON d.document_id = f.document_id
     INNER JOIN courses c ON c.course_id = d.course_id
     WHERE c.user_id = ? AND f.is_active = 1'
);
$flashcardStmt->execute([$userId]);
$flashcardCount = (int) $flashcardStmt->fetchColumn();

$scoreStmt = $pdo->prepare(
    'SELECT COALESCE(AVG((score_points / NULLIF(maximum_points, 0)) * 100), 0)
     FROM quiz_attempts
     WHERE user_id = ? AND attempt_status = \'completed\''
);
$scoreStmt->execute([$userId]);
$averageScore = (int) round((float) $scoreStmt->fetchColumn());

$minutesStmt = $pdo->prepare(
    'SELECT COALESCE(SUM(duration_minutes), 0)
     FROM study_sessions
     WHERE user_id = ? AND started_at >= DATE_SUB(CURRENT_DATE, INTERVAL 7 DAY)'
);
$minutesStmt->execute([$userId]);
$weeklyMinutes = (int) $minutesStmt->fetchColumn();

$recentStmt = $pdo->prepare(
    'SELECT d.document_id, d.title, d.processing_status, c.course_code, d.uploaded_at
     FROM documents d
     INNER JOIN courses c ON c.course_id = d.course_id
     WHERE c.user_id = ?
     ORDER BY d.uploaded_at DESC
     LIMIT 5'
);
$recentStmt->execute([$userId]);
$recentDocuments = $recentStmt->fetchAll();

$pageTitle = 'Dashboard';
app_layout_start($pageTitle, 'dashboard');
?>

<section class="dashboard-hero" aria-labelledby="dashboard-title">
    <div>
        <span class="eyebrow"><?= e(date('l, j F')) ?></span>
        <h1 id="dashboard-title">Good to see you, <?= e($fullName) ?>.</h1>
        <p>Pick up where you left off and make today’s study time count.</p>
    </div>
    <div class="daily-goal" aria-label="Weekly study time">
        <strong><?= e(min(99, (int) round(($weeklyMinutes / 60) * 10))) ?>%</strong>
        <span><b>Study time</b><small><?= e($weeklyMinutes) ?> of 600 minutes</small></span>
    </div>
</section>

<section class="stats" aria-label="Study overview">
    <article class="stat-card">
        <div class="stat-card-top"><span class="stat-icon teal"><i data-lucide="book-open"></i></span><span class="stat-change"><?= e($courseCount) ?> total</span></div>
        <span class="stat-label">Courses</span><strong class="stat-value"><?= e($courseCount) ?></strong><small>Your subjects</small>
    </article>
    <article class="stat-card">
        <div class="stat-card-top"><span class="stat-icon coral"><i data-lucide="files"></i></span><span class="stat-change"><?= e($documentCount) ?> total</span></div>
        <span class="stat-label">Study documents</span><strong class="stat-value"><?= e($documentCount) ?></strong><small>Uploaded resources</small>
    </article>
    <article class="stat-card">
        <div class="stat-card-top"><span class="stat-icon violet"><i data-lucide="layers-3"></i></span><span class="stat-change"><?= e($flashcardCount) ?> ready</span></div>
        <span class="stat-label">Flashcards</span><strong class="stat-value"><?= e($flashcardCount) ?></strong><small>Active study cards</small>
    </article>
    <article class="stat-card">
        <div class="stat-card-top"><span class="stat-icon blue"><i data-lucide="trophy"></i></span><span class="stat-change">Attempts</span></div>
        <span class="stat-label">Average quiz score</span><strong class="stat-value"><?= e($averageScore) ?>%</strong><small>Completed quizzes</small>
    </article>
</section>

<div class="dashboard-grid primary-grid">
    <section class="panel learning" aria-labelledby="learning-title">
        <div class="section-header">
            <div><span class="eyebrow">Your courses</span><h2 id="learning-title">Continue learning</h2></div>
            <a href="<?= e(app_url('public/course.php')) ?>">View all <i data-lucide="arrow-up-right"></i></a>
        </div>
        <div class="course-list">
            <?php if (!$courses): ?>
                <p class="muted">No courses yet. Create your first course to begin.</p>
                <a class="button dark" href="<?= e(app_url('public/course.php')) ?>">Create course <i data-lucide="arrow-right"></i></a>
            <?php else: ?>
                <?php foreach ($courses as $index => $course): ?>
                    <article class="course-row">
                        <span class="monogram <?= $index % 2 === 0 ? 'coral' : '' ?>"><?= e(substr($course['course_code'], 0, 2)) ?></span>
                        <div class="course-copy">
                            <small><?= e($course['course_code']) ?> · <?= e($course['course_name']) ?></small>
                            <h3><?= e($course['document_count']) ?> study material<?= (int) $course['document_count'] === 1 ? '' : 's' ?></h3>
                            <div class="course-progress"><span style="width:<?= (int) min(100, ((int) $course['document_count']) * 20) ?>%"></span></div>
                            <small><?= e($course['description'] ?: 'Open this course to continue.') ?></small>
                        </div>
                        <a class="button quiet" href="<?= e(app_url('public/course.php?course_id=' . $course['course_id'])) ?>">Open <i data-lucide="arrow-right"></i></a>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="panel quick-actions" aria-labelledby="actions-title">
        <div class="section-header"><div><span class="eyebrow">Shortcuts</span><h2 id="actions-title">Quick actions</h2></div></div>
        <div class="action-grid">
            <a href="<?= e(app_url('public/course.php')) ?>"><i data-lucide="upload"></i><b>Upload notes</b><small>Choose a course</small></a>
            <a href="<?= e(app_url('public/ai-workspace.php')) ?>"><i data-lucide="sparkles"></i><b>AI Workspace</b><small>Summaries and tools</small></a>
            <a href="<?= e(app_url('public/flashcards-library.php')) ?>"><i data-lucide="layers-3"></i><b>Flashcards</b><small>Review concepts</small></a>
            <a href="<?= e(app_url('public/quizzes.php')) ?>"><i data-lucide="clipboard-check"></i><b>Quizzes</b><small>Test yourself</small></a>
        </div>
    </section>
</div>

<div class="dashboard-grid secondary-grid">
    <section class="panel" aria-labelledby="recent-title">
        <div class="section-header"><div><span class="eyebrow">Latest uploads</span><h2 id="recent-title">Recent documents</h2></div><a href="<?= e(app_url('public/documents.php')) ?>">View all <i data-lucide="arrow-up-right"></i></a></div>
        <div class="course-list">
            <?php if (!$recentDocuments): ?>
                <p class="muted">Your uploaded documents will appear here.</p>
            <?php else: ?>
                <?php foreach ($recentDocuments as $document): ?>
                    <a class="course-row" href="<?= e(app_url('public/document.php?document_id=' . $document['document_id'])) ?>">
                        <span class="monogram">PDF</span>
                        <div class="course-copy"><small><?= e($document['course_code']) ?></small><h3><?= e($document['title']) ?></h3><small><?= e($document['processing_status']) ?> · <?= e($document['uploaded_at']) ?></small></div>
                        <i data-lucide="arrow-right"></i>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="panel" aria-labelledby="progress-title">
        <div class="section-header"><div><span class="eyebrow">This week</span><h2 id="progress-title">Study progress</h2></div><a href="<?= e(app_url('public/progress.php')) ?>">Details <i data-lucide="arrow-up-right"></i></a></div>
        <p class="muted">You have studied for <?= e($weeklyMinutes) ?> minutes in the last seven days.</p>
        <div class="course-progress" style="height:10px;margin-top:24px"><span style="width:<?= e(min(100, (int) round(($weeklyMinutes / 600) * 100))) ?>%"></span></div>
        <p class="muted" style="margin-top:12px"><?= e(min(100, (int) round(($weeklyMinutes / 600) * 100))) ?>% of your weekly goal</p>
    </section>
</div>

<?php app_layout_end(); ?>
