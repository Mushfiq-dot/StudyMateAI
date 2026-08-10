<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/admin/dashboard.php');
}

verify_csrf();

$userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
$status = post_string('account_status', 20);

if (!$userId || !in_array($status, ['active', 'blocked'], true)) {
    set_flash('error', 'Invalid account status request.');
    redirect('public/admin/dashboard.php');
}

if ($userId === current_user_id()) {
    set_flash('error', 'You cannot block your own administrator account.');
    redirect('public/admin/dashboard.php');
}

$stmt = $pdo->prepare('UPDATE users SET account_status = ? WHERE user_id = ?');
$stmt->execute([$status, $userId]);

if ($stmt->rowCount() === 1) {
    audit_log('status_change', 'user', $userId, 'Account status changed to ' . $status . '.');
    set_flash('success', 'User status updated.');
} else {
    set_flash('error', 'The user was not found or already had that status.');
}

redirect('public/admin/dashboard.php');
