<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
require_once __DIR__ . '/../includes/app_layout.php';

$quizId = filter_input(INPUT_GET, 'quiz_id', FILTER_VALIDATE_INT);
$attemptId = filter_input(INPUT_GET, 'attempt_id', FILTER_VALIDATE_INT);

$quizStmt = $pdo->prepare(
    'SELECT q.quiz_id, q.title, q.instructions, q.difficulty, d.document_id, d.title AS document_title, c.course_code
     FROM quizzes q INNER JOIN documents d ON d.document_id = q.document_id INNER JOIN courses c ON c.course_id = d.course_id
     WHERE q.quiz_id = ? AND c.user_id = ? LIMIT 1'
);
$quizStmt->execute([$quizId, current_user_id()]);
$quiz = $quizStmt->fetch();

if (!$quiz) {
    http_response_code(404);
    exit('Quiz not found.');
}

$questionStmt = $pdo->prepare('SELECT quiz_question_id, question_order, question_text, points FROM quiz_questions WHERE quiz_id = ? ORDER BY question_order');
$questionStmt->execute([$quizId]);
$questions = $questionStmt->fetchAll();

$optionStmt = $pdo->prepare('SELECT option_id, option_letter, option_text FROM quiz_question_options WHERE quiz_question_id = ? ORDER BY option_letter');
foreach ($questions as &$question) {
    $optionStmt->execute([$question['quiz_question_id']]);
    $question['options'] = $optionStmt->fetchAll();
}
unset($question);

$result = null;
if ($attemptId) {
    $resultStmt = $pdo->prepare('SELECT score_points, maximum_points, submitted_at FROM quiz_attempts WHERE attempt_id = ? AND quiz_id = ? AND user_id = ? LIMIT 1');
    $resultStmt->execute([$attemptId, $quizId, current_user_id()]);
    $result = $resultStmt->fetch();

    if ($result) {
        $maximumPoints = (float) $result['maximum_points'];
        $result['percentage'] = $maximumPoints > 0
            ? round(((float) $result['score_points'] / $maximumPoints) * 100)
            : 0;
    }
}

app_layout_start($quiz['title'], 'quizzes', ['take-quiz.css']);
?>

<section class="dashboard-hero">
    <div><a class="back-link" href="<?= e(app_url('public/document.php?document_id=' . $quiz['document_id'])) ?>">← <?= e($quiz['document_title']) ?></a><span class="eyebrow"><?= e($quiz['course_code']) ?></span><h1><?= e($quiz['title']) ?></h1><p><?= e($quiz['instructions'] ?: 'Choose the best answer for each question.') ?></p></div>
    <div class="button-row"><span class="status status-<?= e($quiz['difficulty'] ?: 'pending') ?>"><?= e($quiz['difficulty'] ?: 'mixed') ?></span><form method="post" action="<?= e(app_url('quiz/delete.php')) ?>" onsubmit="return confirm('Delete this quiz and all its attempts?');"><?= csrf_field() ?><input type="hidden" name="quiz_id" value="<?= e($quizId) ?>"><button class="button quiet danger" type="submit">Delete quiz</button></form></div>
</section>

<?php if ($result): ?><section class="result-card card"><span class="eyebrow">Your result</span><h2><?= e($result['percentage']) ?>% · <?= e(number_format((float) $result['score_points'], 2)) ?> / <?= e(number_format((float) $result['maximum_points'], 2)) ?> points</h2><p class="muted">Your marks have been saved. Submitted <?= e($result['submitted_at']) ?>.</p><a class="button dark" href="<?= e(app_url('public/quiz.php?quiz_id=' . $quizId)) ?>">Try again</a></section><?php endif; ?>

<?php if (!$questions): ?>
    <div class="empty-state card"><h3>This quiz has no questions.</h3></div>
<?php else: ?>
    <form method="post" action="<?= e(app_url('quiz/submit.php')) ?>" class="quiz-form">
        <?= csrf_field() ?><input type="hidden" name="quiz_id" value="<?= e($quizId) ?>">
        <?php foreach ($questions as $question): ?>
            <section class="question-card card"><span class="eyebrow">Question <?= e($question['question_order']) ?></span><h2><?= e($question['question_text']) ?></h2><div class="quiz-options">
                <?php foreach ($question['options'] as $option): ?><label class="quiz-option"><input type="radio" name="answers[<?= e($question['quiz_question_id']) ?>]" value="<?= e($option['option_id']) ?>" required><span><strong><?= e($option['option_letter']) ?>.</strong> <?= e($option['option_text']) ?></span></label><?php endforeach; ?>
            </div></section>
        <?php endforeach; ?>
        <button class="button coral-button" type="submit">Submit quiz <i data-lucide="check"></i></button>
    </form>
<?php endif; ?>

<?php app_layout_end(['take-quiz.js']); ?>
