<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/quizzes.php');
}

verify_csrf();

$quizId = filter_input(INPUT_POST, 'quiz_id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare(
    'SELECT q.quiz_id, d.document_id
     FROM quizzes q
     INNER JOIN documents d ON d.document_id = q.document_id
     INNER JOIN courses c ON c.course_id = d.course_id
     WHERE q.quiz_id = ? AND c.user_id = ?
     LIMIT 1'
);
$stmt->execute([$quizId, current_user_id()]);
$quiz = $stmt->fetch();

if (!$quiz) {
    set_flash('error', 'The quiz could not be found.');
    redirect('public/quizzes.php');
}

try {
    $delete = $pdo->prepare('DELETE FROM quizzes WHERE quiz_id = ?');
    $delete->execute([$quizId]);
    set_flash('success', 'Quiz and its attempts were deleted.');
} catch (Throwable $exception) {
    error_log('Quiz deletion failed: ' . $exception->getMessage());
    set_flash('error', 'The quiz could not be deleted.');
}

redirect('public/quizzes.php');
