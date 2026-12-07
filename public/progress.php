<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/app_layout.php';

$userId = current_user_id();
$courseStmt = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE user_id = ?'); $courseStmt->execute([$userId]); $courseCount = (int) $courseStmt->fetchColumn();
$documentStmt = $pdo->prepare('SELECT COUNT(*) FROM documents d INNER JOIN courses c ON c.course_id = d.course_id WHERE c.user_id = ?'); $documentStmt->execute([$userId]); $documentCount = (int) $documentStmt->fetchColumn();
$minutesStmt = $pdo->prepare('SELECT COALESCE(SUM(duration_minutes), 0) FROM study_sessions WHERE user_id = ?'); $minutesStmt->execute([$userId]); $studyMinutes = (int) $minutesStmt->fetchColumn();
$scoreStmt = $pdo->prepare("SELECT COALESCE(AVG((score_points / NULLIF(maximum_points, 0)) * 100), 0) FROM quiz_attempts WHERE user_id = ? AND attempt_status = 'completed'"); $scoreStmt->execute([$userId]); $averageScore = (int) round((float) $scoreStmt->fetchColumn());

app_layout_start('Progress', 'progress', ['progress.css']);
?>

<section class="dashboard-hero"><div><span class="eyebrow">Your learning activity</span><h1>Progress</h1><p>Keep track of the work you have completed in StudyMate.</p></div></section>
<section class="stats"><article class="stat-card"><span class="stat-label">Courses</span><strong class="stat-value"><?= e($courseCount) ?></strong><small>Your subjects</small></article><article class="stat-card"><span class="stat-label">Documents</span><strong class="stat-value"><?= e($documentCount) ?></strong><small>Uploaded resources</small></article><article class="stat-card"><span class="stat-label">Study time</span><strong class="stat-value"><?= e(round($studyMinutes / 60, 1)) ?>h</strong><small>Total recorded</small></article><article class="stat-card"><span class="stat-label">Quiz score</span><strong class="stat-value"><?= e($averageScore) ?>%</strong><small>Completed attempts</small></article></section>
<section class="panel"><div class="section-header"><div><span class="eyebrow">Next step</span><h2>Continue studying</h2></div></div><p class="muted">Open your AI Workspace to create summaries, flashcards, and quizzes from your documents.</p><a class="button dark" href="<?= e(app_url('public/ai-workspace.php')) ?>">Open AI Workspace <i data-lucide="arrow-right"></i></a></section>

<?php app_layout_end(); ?>
