<?php
$currentPage = basename($_SERVER["PHP_SELF"]);
?>

<aside class="admin-sidebar">

    <div class="admin-sidebar-top">

        <a
            href="admin-dashboard.php"
            class="admin-brand"
        >
            <span class="admin-brand-mark">
                S
            </span>

            <span class="admin-brand-copy">
                <strong>StudyMate</strong>
                <small>Admin console</small>
            </span>
        </a>

        <nav
            class="admin-navigation"
            aria-label="Admin navigation"
        >

            <a
                href="admin-dashboard.php"
                class="<?php echo $currentPage === "admin-dashboard.php"
                    ? "active"
                    : ""; ?>"
            >
                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>
            </a>

            <a
                href="admin-users.php"
                class="<?php echo $currentPage === "admin-users.php"
                    ? "active"
                    : ""; ?>"
            >
                <i data-lucide="users"></i>
                <span>Users</span>
            </a>

            <a
                href="admin-courses.php"
                class="<?php echo $currentPage === "admin-courses.php"
                    ? "active"
                    : ""; ?>"
            >
                <i data-lucide="book-open"></i>
                <span>Courses</span>
            </a>

            <a
                href="admin-content.php"
                class="<?php echo $currentPage === "admin-content.php"
                    ? "active"
                    : ""; ?>"
            >
                <i data-lucide="folder-kanban"></i>
                <span>Content</span>
            </a>

            <a
                href="admin-reports.php"
                class="<?php echo $currentPage === "admin-reports.php"
                    ? "active"
                    : ""; ?>"
            >
                <i data-lucide="chart-no-axes-combined"></i>
                <span>Reports</span>
            </a>

            <a
                href="admin-settings.php"
                class="<?php echo $currentPage === "admin-settings.php"
                    ? "active"
                    : ""; ?>"
            >
                <i data-lucide="settings"></i>
                <span>Settings</span>
            </a>

        </nav>

    </div>

    <div class="admin-sidebar-bottom">

        <div class="admin-profile-card">

            <span class="admin-profile-avatar">
                AD
            </span>

            <span class="admin-profile-copy">
                <strong>Admin User</strong>
                <small>Super Administrator</small>
            </span>

        </div>

        <div class="admin-sidebar-links">

            <a href="dashboard.php">
                <i data-lucide="arrow-left"></i>
                <span>Student dashboard</span>
            </a>

            <a href="../index.php">
                <i data-lucide="house"></i>
                <span>Main website</span>
            </a>

            <a
                href="admin-logout.php"
                class="admin-logout-link"
            >
                <i data-lucide="log-out"></i>
                <span>Logout</span>
            </a>

        </div>

    </div>

</aside>