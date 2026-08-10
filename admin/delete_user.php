<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/admin/dashboard.php');
}

verify_csrf();

$userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);

if (!$userId || $userId === current_user_id()) {
    set_flash('error', 'You cannot delete your own administrator account.');
    redirect('public/admin/dashboard.php');
}

$fileStmt = $pdo->prepare(
    'SELECT d.stored_file_name
     FROM documents d
     INNER JOIN courses c ON c.course_id = d.course_id
     WHERE c.user_id = ?'
);
$fileStmt->execute([$userId]);
$storedFiles = $fileStmt->fetchAll(PDO::FETCH_COLUMN);

$userStmt = $pdo->prepare('SELECT full_name, email FROM users WHERE user_id = ? LIMIT 1');
$userStmt->execute([$userId]);
$user = $userStmt->fetch();

if (!$user) {
    set_flash('error', 'The user could not be found.');
    redirect('public/admin/dashboard.php');
}

try {
    $pdo->beginTransaction();
    audit_log('delete', 'user', $userId, 'Deleted user ' . $user['email'] . '.');

    $delete = $pdo->prepare('DELETE FROM users WHERE user_id = ?');
    $delete->execute([$userId]);

    if ($delete->rowCount() !== 1) {
        throw new RuntimeException('The user could not be deleted.');
    }

    $pdo->commit();

    foreach ($storedFiles as $storedFile) {
        $safeFile = basename((string) $storedFile);
        $path = rtrim(UPLOAD_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $safeFile;
        if ($safeFile !== '' && is_file($path)) {
            @unlink($path);
        }
    }

    set_flash('success', 'User and associated study data were deleted.');
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Admin user deletion failed: ' . $exception->getMessage());
    set_flash('error', 'The user could not be deleted.');
}

redirect('public/admin/dashboard.php');
