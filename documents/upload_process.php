<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/course.php');
}

verify_csrf();

$courseId = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);
$courseStmt = $pdo->prepare('SELECT course_id FROM courses WHERE course_id = ? AND user_id = ? LIMIT 1');
$courseStmt->execute([$courseId, current_user_id()]);

if (!$courseId || !$courseStmt->fetch()) {
    set_flash('error', 'The selected course was not found.');
    redirect('public/course.php');
}

if (!isset($_FILES['pdf_file'])) {
    set_flash('error', 'Please choose a PDF file to upload.');
    redirect('public/upload.php?course_id=' . $courseId);
}

$file = $_FILES['pdf_file'];

if ((int) $file['error'] !== UPLOAD_ERR_OK) {
    $message = match ((int) $file['error']) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The PDF is larger than the upload limit.',
        UPLOAD_ERR_PARTIAL => 'The upload was interrupted. Please try again.',
        UPLOAD_ERR_NO_FILE => 'Please choose a PDF file to upload.',
        default => 'The PDF could not be uploaded. Please try again.'
    };
    set_flash('error', $message);
    redirect('public/upload.php?course_id=' . $courseId);
}

if (!is_uploaded_file($file['tmp_name'])) {
    set_flash('error', 'The uploaded file could not be verified.');
    redirect('public/upload.php?course_id=' . $courseId);
}

if ((int) $file['size'] < 1 || (int) $file['size'] > MAX_UPLOAD_BYTES) {
    set_flash('error', 'The PDF must be 10 MB or smaller.');
    redirect('public/upload.php?course_id=' . $courseId);
}

if (!class_exists('finfo')) {
    set_flash('error', 'PHP Fileinfo is not enabled in XAMPP.');
    redirect('public/upload.php?course_id=' . $courseId);
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($file['tmp_name']);

if ($mimeType !== 'application/pdf' || strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'pdf') {
    set_flash('error', 'Only PDF files are accepted.');
    redirect('public/upload.php?course_id=' . $courseId);
}

$autoload = __DIR__ . '/../vendor/autoload.php';

if (!is_file($autoload)) {
    set_flash('error', 'PDF support is not installed yet. Run composer install inside the project folder.');
    redirect('public/upload.php?course_id=' . $courseId);
}

require_once $autoload;

$storedName = bin2hex(random_bytes(20)) . '.pdf';
$storedPath = rtrim(UPLOAD_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $storedName;
$originalName = trim((string) $file['name']);
$originalName = function_exists('mb_substr') ? mb_substr($originalName, 0, 255) : substr($originalName, 0, 255);
$title = trim(pathinfo($originalName, PATHINFO_FILENAME));
$title = function_exists('mb_substr') ? mb_substr($title, 0, 200) : substr($title, 0, 200);
$title = $title !== '' ? $title : 'Untitled document';

try {
    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0750, true)) {
        throw new RuntimeException('Upload directory could not be created.');
    }

    if (!move_uploaded_file($file['tmp_name'], $storedPath)) {
        throw new RuntimeException('The uploaded file could not be saved.');
    }

    $parser = new \Smalot\PdfParser\Parser();
    $pdf = $parser->parseFile($storedPath);
    $text = trim((string) $pdf->getText());
    $text = preg_replace('/\s+/u', ' ', $text) ?? $text;
    $pageCount = is_callable([$pdf, 'getPages']) ? count($pdf->getPages()) : null;

    if (strlen($text) < 20) {
        throw new RuntimeException('This PDF has no readable text. Try a text-based PDF first.');
    }

    $pdo->beginTransaction();

    $documentInsert = $pdo->prepare(
        'INSERT INTO documents
            (course_id, title, original_file_name, stored_file_name, file_type, file_size_bytes, page_count, processing_status)
         VALUES (?, ?, ?, ?, ?, ?, ?, \'processed\')'
    );
    $documentInsert->execute([
        $courseId,
        $title,
        $originalName,
        $storedName,
        'PDF',
        (int) $file['size'],
        $pageCount
    ]);
    $documentId = (int) $pdo->lastInsertId();

    $words = preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
    $chunkInsert = $pdo->prepare(
        'INSERT INTO document_chunks (document_id, chunk_number, chunk_text, token_count)
         VALUES (?, ?, ?, ?)'
    );

    foreach (array_chunk($words, 300) as $index => $chunkWords) {
        $chunkText = implode(' ', $chunkWords);
        $chunkInsert->execute([$documentId, $index + 1, $chunkText, count($chunkWords)]);
    }

    $processed = $pdo->prepare('UPDATE documents SET processed_at = CURRENT_TIMESTAMP WHERE document_id = ?');
    $processed->execute([$documentId]);

    $pdo->commit();
    set_flash('success', 'PDF uploaded and split into study chunks.');
    redirect('public/document.php?document_id=' . $documentId);
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if (is_file($storedPath)) {
        unlink($storedPath);
    }

    set_flash('error', app_exception_message($exception, 'The PDF could not be processed. Please try another text-based PDF.'));
    redirect('public/upload.php?course_id=' . $courseId);
}
