<?php

require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/admin/login.php');
}

verify_csrf();

$email = strtolower(post_string('email'));
$password = (string) ($_POST['password'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    set_flash('error', 'Administrator email or password is incorrect.');
    redirect('public/admin/login.php');
}

$stmt = $pdo->prepare(
    'SELECT user_id, full_name, email, password_hash, account_status, role
     FROM users
     WHERE email = ?
     LIMIT 1'
);
$stmt->execute([$email]);
$user = $stmt->fetch();

if (
    !$user ||
    $user['role'] !== 'admin' ||
    $user['account_status'] !== 'active' ||
    !password_verify($password, $user['password_hash'])
) {
    set_flash('error', 'Administrator email or password is incorrect.');
    redirect('public/admin/login.php');
}

session_regenerate_id(true);
$_SESSION['_csrf'] = bin2hex(random_bytes(32));
$_SESSION['user_id'] = (int) $user['user_id'];
$_SESSION['full_name'] = $user['full_name'];
$_SESSION['role'] = 'admin';
$_SESSION['admin_logged_in'] = true;

$update = $pdo->prepare('UPDATE users SET last_login_at = CURRENT_TIMESTAMP WHERE user_id = ?');
$update->execute([$user['user_id']]);

audit_log('login', 'system', null, 'Administrator logged in.');

redirect('public/admin/dashboard.php');
