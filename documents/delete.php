<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/documents.php');
}

verify_csrf();

$documentId = filter_input(INPUT_POST, 'document_id', FILTER_VALIDATE_INT);

$stmt = $pdo->prepare(
    'SELECT d.stored_file_name, c.course_id
     FROM documents d INNER JOIN courses c ON c.course_id = d.course_id
     WHERE d.document_id = ? AND c.user_id = ? LIMIT 1'
);
$stmt->execute([$documentId, current_user_id()]);
$document = $stmt->fetch();

if (!$document) {
    set_flash('error', 'The document could not be found.');
    redirect('public/documents.php');
}

try {
    $delete = $pdo->prepare('DELETE FROM documents WHERE document_id = ?');
    $delete->execute([$documentId]);

    $safeFile = basename((string) $document['stored_file_name']);
    $path = rtrim(UPLOAD_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $safeFile;
    if ($safeFile !== '' && is_file($path)) {
        @unlink($path);
    }

    set_flash('success', 'Document and its generated study content were deleted.');
} catch (Throwable $exception) {
    error_log('Document deletion failed: ' . $exception->getMessage());
    set_flash('error', 'The document could not be deleted.');
}

redirect('public/course.php?course_id=' . (int) $document['course_id']);
