<?php

function app_asset_url(string $path): string
{
    return app_url('public/assets/app/' . ltrim($path, '/'));
}

function app_layout_start(string $pageTitle, string $activePage = 'dashboard', array $styles = []): void
{
    $name = trim((string) ($_SESSION['full_name'] ?? 'Student'));
    $initial = strtoupper(substr($name !== '' ? $name : 'S', 0, 1));
    $styles = array_values(array_unique(array_merge(['dashboard.css', 'functional.css', 'controls.css'], $styles)));
    $successMessage = get_flash('success');
    $errorMessage = get_flash('error');

    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" href="<?= e(app_url('public/assets/favicon.svg')) ?>" type="image/svg+xml">
        <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
        <title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <?php foreach ($styles as $style): ?>
            <link rel="stylesheet" href="<?= e(app_asset_url('css/' . $style)) ?>">
        <?php endforeach; ?>
    </head>
    <body data-app-url="<?= e(app_url('')) ?>">
    <div class="dashboard">
        <aside class="sidebar" id="dashboard-sidebar">
            <div>
                <div class="sidebar-logo">
                    <div class="logo-icon">S</div>
                    <div class="logo-text">
                        <h2>StudyMate</h2>
                        <span>Learning Workspace</span>
                    </div>
                    <button class="sidebar-close" type="button" data-sidebar-close aria-label="Close navigation">
                        <i data-lucide="x"></i>
                    </button>
                </div>

                <nav class="sidebar-menu" aria-label="Dashboard navigation">
                    <?php app_nav_item('dashboard', 'Dashboard', 'layout-dashboard', 'public/dashboard.php', $activePage); ?>
                    <?php app_nav_item('courses', 'Courses', 'book-open', 'public/course.php', $activePage); ?>
                    <?php app_nav_item('documents', 'Documents', 'folder', 'public/documents.php', $activePage); ?>
                    <?php app_nav_item('ai', 'AI Workspace', 'message-square-text', 'public/ai-workspace.php', $activePage); ?>
                    <?php app_nav_item('flashcards', 'Flashcards', 'layers-3', 'public/flashcards-library.php', $activePage); ?>
                    <?php app_nav_item('quizzes', 'Quizzes', 'clipboard-list', 'public/quizzes.php', $activePage); ?>
                    <?php app_nav_item('progress', 'Progress', 'chart-column', 'public/progress.php', $activePage); ?>
                    <?php app_nav_item('profile', 'Profile', 'user', 'public/profile.php', $activePage); ?>
                    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                        <?php app_nav_item('admin', 'Admin Dashboard', 'shield-check', 'public/admin/dashboard.php', $activePage, 'admin-sidebar-link'); ?>
                    <?php endif; ?>
                </nav>
            </div>

            <div class="sidebar-footer">
                <?php app_nav_item('settings', 'Settings', 'settings', 'public/settings.php', $activePage); ?>
                <div class="streak">
                    <i data-lucide="flame"></i>
                    <span><b>Study workspace</b><small>Keep learning today</small></span>
                </div>
            </div>
        </aside>

        <div class="sidebar-scrim" data-sidebar-close></div>
        <main class="main">
            <header class="topbar">
                <button class="icon-button menu-button" type="button" data-sidebar-toggle aria-label="Open navigation" aria-expanded="false">
                    <i data-lucide="menu"></i>
                </button>
                <label class="topbar-search">
                    <i data-lucide="search"></i>
                    <input type="search" placeholder="Search courses, documents, summaries…" aria-label="Search">
                    <span>Ctrl K</span>
                </label>
                <div class="topbar-actions">
                    <button class="icon-button" type="button" data-theme-toggle aria-label="Switch to dark mode">
                        <i data-lucide="moon"></i>
                    </button>
                    <a class="profile-button" href="<?= e(app_url('public/profile.php')) ?>">
                        <span class="profile-avatar"><?= e($initial) ?></span>
                        <span class="profile-copy"><strong><?= e($name) ?></strong><small><?= e(($_SESSION['role'] ?? 'student') === 'admin' ? 'Administrator' : 'Student') ?></small></span>
                        <i data-lucide="chevron-down"></i>
                    </a>
                </div>
            </header>

            <?php if ($successMessage): ?>
                <div class="alert alert-success"><?= e($successMessage) ?></div>
            <?php endif; ?>
            <?php if ($errorMessage): ?>
                <div class="alert alert-error"><?= e($errorMessage) ?></div>
            <?php endif; ?>
    <?php
}

function app_nav_item(string $key, string $label, string $icon, string $path, string $activePage, string $extraClass = ''): void
{
    $classes = trim(($activePage === $key ? 'active ' : '') . $extraClass);
    ?>
    <a href="<?= e(app_url($path)) ?>" class="<?= e($classes) ?>">
        <i data-lucide="<?= e($icon) ?>"></i>
        <span><?= e($label) ?></span>
    </a>
    <?php
}

function app_layout_end(array $scripts = []): void
{
    ?>
        </main>
    </div>
    <div class="toast" role="status" aria-live="polite"></div>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="<?= e(app_url('public/assets/app.js')) ?>"></script>
    <script src="<?= e(app_asset_url('js/dashboard.js')) ?>"></script>
    <?php foreach ($scripts as $script): ?>
        <script src="<?= e(app_asset_url('js/' . $script)) ?>"></script>
    <?php endforeach; ?>
    </body>
    </html>
    <?php
}
