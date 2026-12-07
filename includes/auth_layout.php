<?php

function auth_layout_start(string $title): void
{
    $error = get_flash('error');
    $success = get_flash('success');
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" href="<?= e(app_url('public/assets/favicon.svg')) ?>" type="image/svg+xml">
        <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
        <title><?= e($title) ?> · <?= e(APP_NAME) ?></title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="<?= e(app_asset_url('css/style.css')) ?>">
        <link rel="stylesheet" href="<?= e(app_asset_url('css/login.css')) ?>">
        <link rel="stylesheet" href="<?= e(app_asset_url('css/functional.css')) ?>">
    </head>
    <body class="login-page">
    <?php if ($error || $success): ?><div class="auth-alert alert <?= $error ? 'alert-error' : 'alert-success' ?>"><?= e($error ?: $success) ?></div><?php endif; ?>
    <?php
}

function auth_layout_end(): void
{
    ?>
    <script src="<?= e(app_url('public/assets/app.js')) ?>"></script>
    </body>
    </html>
    <?php
}
