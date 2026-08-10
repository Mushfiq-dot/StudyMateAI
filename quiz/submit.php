<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/dashboard.php');
}

verify_csrf();

$quizId = filter_input(INPUT_POST, 'quiz_id', FILTER_VALIDATE_INT);
$answers = is_array($_POST['answers'] ?? null) ? $_POST['answers'] : [];

$quizStmt = $pdo->prepare(
    'SELECT q.quiz_id
     FROM quizzes q
     INNER JOIN documents d ON d.document_id = q.document_id
     INNER JOIN courses c ON c.course_id = d.course_id
     WHERE q.quiz_id = ? AND c.user_id = ?
     LIMIT 1'
);
$quizStmt->execute([$quizId, current_user_id()]);

if (!$quizId || !$quizStmt->fetch()) {
    set_flash('error', 'The quiz could not be found.');
    redirect('public/dashboard.php');
}

$questionStmt = $pdo->prepare(
    'SELECT qq.quiz_question_id, qq.points,
            qo.option_id, qo.is_correct
     FROM quiz_questions qq
     INNER JOIN quiz_question_options qo ON qo.quiz_question_id = qq.quiz_question_id
     WHERE qq.quiz_id = ?
     ORDER BY qq.question_order, qo.option_letter'
);
$questionStmt->execute([$quizId]);
$rows = $questionStmt->fetchAll();

$questions = [];
foreach ($rows as $row) {
    $questionId = (int) $row['quiz_question_id'];
    if (!isset($questions[$questionId])) {
        $questions[$questionId] = [
            'points' => (float) $row['points'],
            'options' => []
        ];
    }
    $questions[$questionId]['options'][(int) $row['option_id']] = (bool) $row['is_correct'];
}

if (!$questions) {
    set_flash('error', 'This quiz has no questions.');
    redirect('public/quiz.php?quiz_id=' . $quizId);
}

$score = 0.0;
$maximum = 0.0;
$answerRows = [];

foreach ($questions as $questionId => $question) {
    $points = (float) $question['points'];
    $maximum += $points;
    $selectedOptionId = filter_var($answers[$questionId] ?? null, FILTER_VALIDATE_INT);
    $isCorrect = $selectedOptionId && isset($question['options'][$selectedOptionId])
        ? $question['options'][$selectedOptionId]
        : false;
    $awarded = $isCorrect ? $points : 0.0;
    $score += $awarded;

    $answerRows[] = [
        $questionId,
        $selectedOptionId ?: null,
        $isCorrect ? 1 : 0,
        $awarded
    ];
}

try {
    $pdo->beginTransaction();

    $attemptInsert = $pdo->prepare(
        "INSERT INTO quiz_attempts
            (quiz_id, user_id, started_at, submitted_at, attempt_status,
             score_points, maximum_points, time_spent_seconds)
         VALUES (?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 'completed', ?, ?, NULL)"
    );
    $attemptInsert->execute([
        $quizId,
        current_user_id(),
        $score,
        $maximum
    ]);
    $attemptId = (int) $pdo->lastInsertId();

    $answerInsert = $pdo->prepare(
        'INSERT INTO attempt_answers
            (attempt_id, quiz_question_id, selected_option_id, is_correct, awarded_points)
         VALUES (?, ?, ?, ?, ?)'
    );

    foreach ($answerRows as $answer) {
        $answerInsert->execute([
            $attemptId,
            $answer[0],
            $answer[1],
            $answer[2],
            $answer[3]
        ]);
    }

    $pdo->commit();
    redirect('public/quiz.php?quiz_id=' . $quizId . '&attempt_id=' . $attemptId);
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    set_flash('error', $exception->getMessage());
    redirect('public/quiz.php?quiz_id=' . $quizId);
}
