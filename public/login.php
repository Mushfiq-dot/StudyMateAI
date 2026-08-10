<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/friend_layout.php';
require_once __DIR__ . '/../includes/friend_auth.php';

if (!empty($_SESSION['user_id'])) {
    redirect('public/dashboard.php');
}

friend_auth_start('Sign in');
?>

<main class="login-layout">
    <section class="login-visual">
        <a href="<?= e(app_url('public/index.php')) ?>" class="login-logo"><span class="login-logo-mark">S</span><span class="login-logo-text"><strong>StudyMate</strong><small>Learning workspace</small></span></a>
        <div class="visual-content"><span class="visual-label">Your academic workspace</span><h1>Continue where your <span>learning left off.</span></h1><p>Return to your courses, documents, summaries, flashcards, and quizzes from one focused workspace.</p><div class="workspace-card"><div class="workspace-card-header"><div><span>Current workspace</span><h3>Database Systems</h3></div><div class="workspace-badge">AI</div></div><div class="workspace-stats"><article><span>Documents</span><strong>∞</strong></article><article><span>Flashcards</span><strong>AI</strong></article><article><span>Quizzes</span><strong>+</strong></article></div></div></div>
        <p class="visual-footer">Designed for focused study and exam preparation.</p>
    </section>
    <section class="login-form-section">
        <div class="login-card">
            <a href="<?= e(app_url('public/index.php')) ?>" class="back-home">← Back to home</a>
            <div class="login-card-heading"><span>Welcome back</span><h2>Sign in to StudyMate</h2><p>Enter your details to continue to your workspace.</p></div>
            <form class="login-form" action="<?= e(app_url('auth/login_process.php')) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="input-group"><label for="email">Email address</label><div class="input-control"><span class="input-icon">@</span><input type="email" id="email" name="email" placeholder="you@example.com" autocomplete="email" required></div></div>
                <div class="input-group"><div class="password-heading"><label for="password">Password</label></div><div class="input-control"><span class="input-icon">⌁</span><input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required></div></div>
                <button type="submit" class="sign-in-button">Sign in <span>↗</span></button>
            </form>
            <p class="account-link">New to StudyMate? <a href="<?= e(app_url('public/register.php')) ?>">Create an account</a></p>
        </div>
    </section>
</main>

<?php friend_auth_end(); ?>
