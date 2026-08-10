<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/friend_layout.php';
require_once __DIR__ . '/../../includes/friend_auth.php';

if (($_SESSION['role'] ?? '') === 'admin') {
    redirect('public/admin/dashboard.php');
}

friend_auth_start('Administrator login');
?>

<main class="login-layout">
    <section class="login-visual"><a href="<?= e(app_url('public/index.php')) ?>" class="login-logo"><span class="login-logo-mark">S</span><span class="login-logo-text"><strong>StudyMate</strong><small>Admin console</small></span></a><div class="visual-content"><span class="visual-label">StudyMate administration</span><h1>Manage the <span>learning workspace.</span></h1><p>Use an account with the administrator role to manage the platform.</p></div><p class="visual-footer">Administrator access is restricted to approved accounts.</p></section>
    <section class="login-form-section"><div class="login-card"><a href="<?= e(app_url('public/login.php')) ?>" class="back-home">← Student login</a><div class="login-card-heading"><span>Administrator access</span><h2>Sign in to admin</h2><p>Your account must have the admin role in the users table.</p></div><form class="login-form" method="post" action="<?= e(app_url('auth/admin_login_process.php')) ?>"><?= csrf_field() ?><div class="input-group"><label for="email">Email address</label><div class="input-control"><span class="input-icon">@</span><input id="email" name="email" type="email" autocomplete="email" required></div></div><div class="input-group"><label for="password">Password</label><div class="input-control"><span class="input-icon">⌁</span><input id="password" name="password" type="password" autocomplete="current-password" required></div></div><button class="sign-in-button" type="submit">Sign in as administrator <span>↗</span></button></form></div></section>
</main>

<?php friend_auth_end(); ?>
