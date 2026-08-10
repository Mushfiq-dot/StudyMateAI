<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/friend_layout.php';
require_once __DIR__ . '/../includes/friend_auth.php';

if (!empty($_SESSION['user_id'])) {
    redirect('public/dashboard.php');
}

friend_auth_start('Create account');
?>

<main class="login-layout">
    <section class="login-visual">
        <a href="<?= e(app_url('public/index.php')) ?>" class="login-logo"><span class="login-logo-mark">S</span><span class="login-logo-text"><strong>StudyMate</strong><small>Learning workspace</small></span></a>
        <div class="visual-content"><span class="visual-label">Built for focused learning</span><h1>Turn scattered notes into <span>a study routine.</span></h1><p>Create courses, upload study materials, and keep your progress organized.</p><div class="workspace-card"><div class="workspace-card-header"><div><span>New workspace</span><h3>Ready to study</h3></div><div class="workspace-badge">S</div></div><div class="workspace-progress"><div class="progress-copy"><span>StudyMate tools</span><strong>Courses · AI · Quizzes</strong></div><div class="progress-track"><div class="progress-value" style="width:72%"></div></div></div></div></div>
        <p class="visual-footer">Designed for focused study and exam preparation.</p>
    </section>
    <section class="login-form-section">
        <div class="login-card">
            <a href="<?= e(app_url('public/index.php')) ?>" class="back-home">← Back to home</a>
            <div class="login-card-heading"><span>Start learning</span><h2>Create your workspace</h2><p>Use your account to organize your study material.</p></div>
            <form class="login-form" action="<?= e(app_url('auth/register_process.php')) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="input-group"><label for="full_name">Full name</label><div class="input-control"><span class="input-icon">S</span><input type="text" id="full_name" name="full_name" placeholder="Your name" autocomplete="name" required></div></div>
                <div class="input-group"><label for="email">Email address</label><div class="input-control"><span class="input-icon">@</span><input type="email" id="email" name="email" placeholder="you@example.com" autocomplete="email" required></div></div>
                <div class="input-group"><label for="password">Password</label><div class="input-control"><span class="input-icon">⌁</span><input type="password" id="password" name="password" minlength="8" autocomplete="new-password" required></div></div>
                <div class="input-group"><label for="confirm_password">Confirm password</label><div class="input-control"><span class="input-icon">✓</span><input type="password" id="confirm_password" name="confirm_password" minlength="8" autocomplete="new-password" required></div></div>
                <button type="submit" class="sign-in-button">Create account <span>↗</span></button>
            </form>
            <p class="account-link">Already have an account? <a href="<?= e(app_url('public/login.php')) ?>">Sign in</a></p>
        </div>
    </section>
</main>

<?php friend_auth_end(); ?>
