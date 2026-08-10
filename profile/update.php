<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/profile.php');
}

verify_csrf();

$userId = current_user_id();
$fullName = post_string('full_name', 100);
$email = strtolower(post_string('email', 190));
$currentPassword = (string) ($_POST['current_password'] ?? '');
$newPassword = (string) ($_POST['new_password'] ?? '');
$confirmPassword = (string) ($_POST['confirm_password'] ?? '');

if (strlen($fullName) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Enter a valid name and email address.');
    redirect('public/profile.php');
}

if ($newPassword !== '' && (strlen($newPassword) < 8 || $newPassword !== $confirmPassword)) {
    set_flash('error', 'The new password must be at least 8 characters and match its confirmation.');
    redirect('public/profile.php');
}

$existing = $pdo->prepare('SELECT user_id FROM users WHERE email = ? AND user_id <> ? LIMIT 1');
$existing->execute([$email, $userId]);
if ($existing->fetch()) {
    set_flash('error', 'That email address is already in use.');
    redirect('public/profile.php');
}

try {
    if ($newPassword !== '') {
        $passwordStmt = $pdo->prepare('SELECT password_hash FROM users WHERE user_id = ? LIMIT 1');
        $passwordStmt->execute([$userId]);
        $hash = (string) $passwordStmt->fetchColumn();

        if ($currentPassword === '' || !password_verify($currentPassword, $hash)) {
            set_flash('error', 'Your current password is incorrect.');
            redirect('public/profile.php');
        }

        $stmt = $pdo->prepare('UPDATE users SET full_name = ?, email = ?, password_hash = ? WHERE user_id = ?');
        $stmt->execute([$fullName, $email, password_hash($newPassword, PASSWORD_DEFAULT), $userId]);
    } else {
        $stmt = $pdo->prepare('UPDATE users SET full_name = ?, email = ? WHERE user_id = ?');
        $stmt->execute([$fullName, $email, $userId]);
    }

    $_SESSION['full_name'] = $fullName;
    set_flash('success', 'Your profile was updated successfully.');
} catch (PDOException $exception) {
    error_log('Profile update failed: ' . $exception->getMessage());
    set_flash('error', 'Your profile could not be updated.');
}

redirect('public/profile.php');
