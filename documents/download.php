<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$documentId = filter_input(INPUT_GET, 'document_id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare(
    'SELECT d.original_file_name, d.stored_file_name
     FROM documents d INNER JOIN courses c ON c.course_id = d.course_id
     WHERE d.document_id = ? AND c.user_id = ? LIMIT 1'
);
$stmt->execute([$documentId, current_user_id()]);
$document = $stmt->fetch();

if (!$document) {
    http_response_code(404);
    exit('Document not found.');
}

$storedFile = basename((string) $document['stored_file_name']);
$path = rtrim(UPLOAD_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $storedFile;

if ($storedFile === '' || !is_file($path) || !is_readable($path)) {
    http_response_code(404);
    exit('The document file is unavailable.');
}

header('Content-Type: application/pdf');
header('Content-Length: ' . (string) filesize($path));
header('Content-Disposition: attachment; filename="' . addcslashes(basename((string) $document['original_file_name']), "\\\"") . '"');
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
