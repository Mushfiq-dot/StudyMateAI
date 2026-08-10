<?php
    $currentPage = basename($_SERVER["PHP_SELF"]);
?>

<aside
    class="sidebar"
    id="dashboard-sidebar"
>
    <div>

        <!-- Logo -->
        <div class="sidebar-logo">

            <div class="logo-icon">
                S
            </div>

            <div class="logo-text">
                <h2>StudyMate</h2>
                <span>Learning Workspace</span>
            </div>

            <button
                class="sidebar-close"
                type="button"
                data-sidebar-close
                aria-label="Close navigation"
            >
                <i data-lucide="x"></i>
            </button>

        </div>

        <!-- Navigation -->
        <nav
            class="sidebar-menu"
            aria-label="Dashboard navigation"
        >

            <a
                href="../../dashboard.php"
                class="<?php echo $currentPage === 'dashboard.php'
                    ? 'active'
                    : ''; ?>"
            >
                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>
            </a>

            <a
                href="../../course.php"
                class="<?php echo $currentPage === 'courses.php'
                    ? 'active'
                    : ''; ?>"
            >
                <i data-lucide="book-open"></i>
                <span>Courses</span>
            </a>

            <a
                href="../../documents.php"
                class="<?php echo $currentPage === 'documents.php'
                    ? 'active'
                    : ''; ?>"
            >
                <i data-lucide="folder"></i>
                <span>Documents</span>
            </a>

            <a
                href="../../ai-workspace.php"
                class="<?php echo $currentPage === 'ai-tutor.php'
                    ? 'active'
                    : ''; ?>"
            >
                <i data-lucide="message-square-text"></i>
                <span>AI Workspace</span>
            </a>

            <a
                href="../../flashcards-library.php"
                class="<?php echo $currentPage === 'flashcards.php'
                    ? 'active'
                    : ''; ?>"
            >
                <i data-lucide="layers-3"></i>
                <span>Flashcards</span>
            </a>

            <a
                href="../../quizzes.php"
                class="<?php echo $currentPage === 'quizzes.php'
                    ? 'active'
                    : ''; ?>"
            >
                <i data-lucide="clipboard-list"></i>
                <span>Quizzes</span>
            </a>

            <a
                href="../../progress.php"
                class="<?php echo $currentPage === 'progress.php'
                    ? 'active'
                    : ''; ?>"
            >
                <i data-lucide="chart-column"></i>
                <span>Progress</span>
            </a>

            <a
                href="../../profile.php"
                class="<?php echo $currentPage === 'profile.php'
                    ? 'active'
                    : ''; ?>"
            >
                <i data-lucide="user"></i>
                <span>Profile</span>
            </a>

            <!-- Admin connection -->
            <a
                href="../../admin/dashboard.php"
                class="admin-sidebar-link
                <?php echo $currentPage === 'admin-dashboard.php'
                    ? 'active'
                    : ''; ?>"
            >
                <i data-lucide="shield-check"></i>
                <span>Admin Dashboard</span>
            </a>

        </nav>

    </div>

    <!-- Footer -->
    <div class="sidebar-footer">

        <a
            href="../../settings.php"
            class="<?php echo $currentPage === 'settings.php'
                ? 'active'
                : ''; ?>"
        >
            <i data-lucide="settings"></i>
            <span>Settings</span>
        </a>

        <div class="streak">

            <i data-lucide="flame"></i>

            <span>
                <b>7 Day Streak</b>
                <small>Keep the rhythm going</small>
            </span>

        </div>

    </div>
</aside>

<!-- Mobile overlay -->
<div class="sidebar-scrim"></div>
