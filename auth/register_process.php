<?php

require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('public/register.php');
}

verify_csrf();

if (!site_setting_enabled('registration_enabled', true)) {
    set_flash('error', 'New account registration is currently disabled.');
    redirect('public/register.php');
}

$fullName = post_string('full_name');
$email = strtolower(post_string('email'));
$password = (string) ($_POST['password'] ?? '');
$confirmPassword = (string) ($_POST['confirm_password'] ?? '');

if (strlen($fullName) < 2 || strlen($fullName) > 100) {
    set_flash('error', 'Please enter your full name.');
    redirect('public/register.php');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Please enter a valid email address.');
    redirect('public/register.php');
}

if (strlen($password) < 8) {
    set_flash('error', 'Your password must contain at least 8 characters.');
    redirect('public/register.php');
}

if ($password !== $confirmPassword) {
    set_flash('error', 'The passwords do not match.');
    redirect('public/register.php');
}

$existing = $pdo->prepare('SELECT user_id FROM users WHERE email = ? LIMIT 1');
$existing->execute([$email]);

if ($existing->fetch()) {
    set_flash('error', 'An account with that email already exists.');
    redirect('public/register.php');
}

try {
    $insert = $pdo->prepare(
        'INSERT INTO users (full_name, email, password_hash, account_status)
         VALUES (?, ?, ?, \'active\')'
    );
    $insert->execute([$fullName, $email, password_hash($password, PASSWORD_DEFAULT)]);
} catch (PDOException $exception) {
    if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
        set_flash('error', 'An account with that email already exists.');
    } else {
        error_log('Registration failed: ' . $exception->getMessage());
        set_flash('error', 'We could not create your account. Please try again.');
    }
    redirect('public/register.php');
}

set_flash('success', 'Account created successfully. You can now log in.');
redirect('public/login.php');
