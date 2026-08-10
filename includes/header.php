<?php

require_once __DIR__ . '/bootstrap.php';

$pageTitle = $pageTitle ?? APP_NAME;
$successMessage = get_flash('success');
$errorMessage = get_flash('error');
$loggedIn = !empty($_SESSION['user_id']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="StudyMate AI turns your course PDFs into summaries, flashcards, and quizzes.">
    <meta name="theme-color" content="#14162b">
    <title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>
    <link rel="icon" href="<?= e(app_url('public/assets/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500&family=Manrope:wght@500;600;700;800&family=IBM+Plex+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(app_url('public/assets/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('public/assets/widgets.css')) ?>">
    <?php if ($loggedIn ?? false): ?>
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <?php endif; ?>
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= e(app_url($loggedIn ? 'public/dashboard.php' : 'public/login.php')) ?>">
        <span class="brand-mark">S</span>
        <span>StudyMate <mark>AI</mark></span>
    </a>

    <?php if ($loggedIn): ?>
        <button type="button" class="nav-toggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="main-nav">
            <span></span>
        </button>
        <nav class="main-nav" id="main-nav">
            <a href="<?= e(app_url('public/dashboard.php')) ?>">Dashboard</a>
            <a href="<?= e(app_url('public/course.php')) ?>">Courses</a>
            <a class="logout-link" href="<?= e(app_url('auth/logout.php')) ?>">Log out</a>
        </nav>
    <?php endif; ?>
</header>

<main class="page-shell">
    <?php if ($successMessage): ?>
        <div class="alert alert-success"><?= e($successMessage) ?></div>
    <?php endif; ?>

    <?php if ($errorMessage): ?>
        <div class="alert alert-error"><?= e($errorMessage) ?></div>
    <?php endif; ?>
