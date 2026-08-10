<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/flashcards-library.php');
}

verify_csrf();

$flashcardId = filter_input(INPUT_POST, 'flashcard_id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare(
    'SELECT f.flashcard_id, f.document_id
     FROM flashcards f
     INNER JOIN documents d ON d.document_id = f.document_id
     INNER JOIN courses c ON c.course_id = d.course_id
     WHERE f.flashcard_id = ? AND c.user_id = ?
     LIMIT 1'
);
$stmt->execute([$flashcardId, current_user_id()]);
$flashcard = $stmt->fetch();

if (!$flashcard) {
    set_flash('error', 'The flashcard could not be found.');
    redirect('public/flashcards-library.php');
}

try {
    $delete = $pdo->prepare('DELETE FROM flashcards WHERE flashcard_id = ?');
    $delete->execute([$flashcardId]);
    set_flash('success', 'Flashcard deleted.');
} catch (Throwable $exception) {
    error_log('Flashcard deletion failed: ' . $exception->getMessage());
    set_flash('error', 'The flashcard could not be deleted.');
}

redirect('public/flashcards.php?document_id=' . (int) $flashcard['document_id']);
