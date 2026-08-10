<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/course.php');
}

verify_csrf();

$courseId = filter_input(INPUT_POST, 'course_id', FILTER_VALIDATE_INT);
$files = [];

try {
    $fileStmt = $pdo->prepare(
        'SELECT d.stored_file_name
         FROM documents d INNER JOIN courses c ON c.course_id = d.course_id
         WHERE c.course_id = ? AND c.user_id = ?'
    );
    $fileStmt->execute([$courseId, current_user_id()]);
    $files = $fileStmt->fetchAll(PDO::FETCH_COLUMN);

    $delete = $pdo->prepare('DELETE FROM courses WHERE course_id = ? AND user_id = ?');
    $delete->execute([$courseId, current_user_id()]);

    if ($delete->rowCount() !== 1) {
        set_flash('error', 'The course could not be found.');
        redirect('public/course.php');
    }

    foreach ($files as $storedFile) {
        $safeFile = basename((string) $storedFile);
        $path = rtrim(UPLOAD_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $safeFile;
        if ($safeFile !== '' && is_file($path)) {
            @unlink($path);
        }
    }

    set_flash('success', 'Course and its study materials were deleted.');
} catch (Throwable $exception) {
    error_log('Course deletion failed: ' . $exception->getMessage());
    set_flash('error', 'The course could not be deleted.');
}

redirect('public/course.php');
