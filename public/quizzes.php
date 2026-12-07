<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/app_layout.php';

$quizSort = (string) ($_GET['sort'] ?? 'newest');
$quizOrderBy = match ($quizSort) {
    'oldest' => 'q.created_at ASC, q.quiz_id ASC',
    'title' => 'q.title ASC, q.quiz_id DESC',
    'difficulty' => 'q.difficulty ASC, q.created_at DESC',
    default => 'q.created_at DESC, q.quiz_id DESC'
};

$stmt = $pdo->prepare(
    'SELECT q.quiz_id, q.title, q.difficulty, q.created_at, d.title AS document_title,
            d.document_id, c.course_code, COUNT(qq.quiz_question_id) AS question_count
     FROM quizzes q
     INNER JOIN documents d ON d.document_id = q.document_id
     INNER JOIN courses c ON c.course_id = d.course_id
     LEFT JOIN quiz_questions qq ON qq.quiz_id = q.quiz_id
     WHERE c.user_id = ?
     GROUP BY q.quiz_id, q.title, q.difficulty, q.created_at, d.title, d.document_id, c.course_code
     ORDER BY ' . $quizOrderBy
);
$stmt->execute([current_user_id()]);
$quizzes = $stmt->fetchAll();

app_layout_start('Quizzes', 'quizzes', ['quizzes.css']);
?>

<section class="dashboard-hero">
    <div><span class="eyebrow">Practice workspace</span><h1>Quizzes</h1><p>Test your understanding with quizzes generated from your study documents.</p></div>
    <a class="button coral-button" href="<?= e(app_url('public/ai-workspace.php')) ?>"><i data-lucide="sparkles"></i> Generate quiz</a>
</section>

<?php if (!$quizzes): ?>
    <div class="empty-state card"><h3>No quizzes yet</h3><p class="muted">Open a document and generate a quiz to practise.</p><a class="button dark" href="<?= e(app_url('public/ai-workspace.php')) ?>">Open AI Workspace</a></div>
<?php else: ?>
    <section class="panel">
        <div class="section-header">
            <div><span class="eyebrow">Saved practice</span><h2><?= e(count($quizzes)) ?> quiz<?= count($quizzes) === 1 ? '' : 'zes' ?></h2></div>
            <form method="get" class="sort-form">
                <label for="quiz-sort">Sort</label>
                <select id="quiz-sort" name="sort">
                    <option value="newest" <?= $quizSort === 'newest' ? 'selected' : '' ?>>Newest</option>
                    <option value="oldest" <?= $quizSort === 'oldest' ? 'selected' : '' ?>>Oldest</option>
                    <option value="title" <?= $quizSort === 'title' ? 'selected' : '' ?>>Title</option>
                    <option value="difficulty" <?= $quizSort === 'difficulty' ? 'selected' : '' ?>>Difficulty</option>
                </select>
                <button class="button quiet" type="submit">Apply</button>
            </form>
            <span class="muted">Choose one to begin</span>
        </div>
        <div class="list-card">
            <?php foreach ($quizzes as $quiz): ?>
                <div class="list-row">
                    <span class="file-icon">Q</span>
                    <a class="list-main list-link" href="<?= e(app_url('public/quiz.php?quiz_id=' . $quiz['quiz_id'])) ?>"><strong><?= e($quiz['title']) ?></strong><small><?= e($quiz['course_code']) ?> · <?= e($quiz['document_title']) ?> · <?= e($quiz['question_count']) ?> questions</small></a>
                    <span class="status status-<?= e($quiz['difficulty'] ?: 'pending') ?>"><?= e($quiz['difficulty'] ?: 'mixed') ?></span>
                    <form method="post" action="<?= e(app_url('quiz/delete.php')) ?>" onsubmit="return confirm('Delete this quiz and all its attempts?');">
                        <?= csrf_field() ?><input type="hidden" name="quiz_id" value="<?= e($quiz['quiz_id']) ?>">
                        <button class="button quiet danger" type="submit">Delete</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php app_layout_end(); ?>
