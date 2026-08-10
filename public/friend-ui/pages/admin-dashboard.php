<?php
session_start();

if (
    !isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true
) {
    header("Location: admin-login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Dashboard | StudyMate</title>

    <link
        rel="stylesheet"
        href="../assets/css/admin.css?v=10"
    >

    <link
        rel="stylesheet"
        href="../assets/css/crud.css?v=10"
    >

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<div class="admin-layout">

    <?php include("../components/admin-sidebar.php"); ?>

    <main class="admin-main">

        <header class="admin-header">

            <div>
                <span class="admin-label">
                    Administration
                </span>

                <h1>Dashboard overview</h1>

                <p>
                    Manage users, courses, documents,
                    quizzes and platform activity.
                </p>
            </div>

            <div class="admin-header-actions">

                <button
                    type="button"
                    class="admin-outline-button"
                    id="refreshAdminDashboard"
                >
                    <i data-lucide="refresh-cw"></i>
                    Refresh
                </button>

                <button
                    type="button"
                    class="admin-primary-button"
                    id="openAdminQuickModal"
                >
                    <i data-lucide="plus"></i>
                    Quick action
                </button>

            </div>

        </header>

        <section class="admin-stat-grid">

            <article class="admin-stat-card">

                <span class="admin-stat-icon teal">
                    <i data-lucide="users"></i>
                </span>

                <div>
                    <small>Total users</small>
                    <strong id="adminUserCount">1,248</strong>
                    <span>42 joined this month</span>
                </div>

            </article>

            <article class="admin-stat-card">

                <span class="admin-stat-icon coral">
                    <i data-lucide="book-open"></i>
                </span>

                <div>
                    <small>Total courses</small>
                    <strong>86</strong>
                    <span>6 added this month</span>
                </div>

            </article>

            <article class="admin-stat-card">

                <span class="admin-stat-icon blue">
                    <i data-lucide="files"></i>
                </span>

                <div>
                    <small>Documents</small>
                    <strong>3,942</strong>
                    <span>128 currently processing</span>
                </div>

            </article>

            <article class="admin-stat-card">

                <span class="admin-stat-icon violet">
                    <i data-lucide="clipboard-check"></i>
                </span>

                <div>
                    <small>Generated quizzes</small>
                    <strong>2,516</strong>
                    <span>93 generated this week</span>
                </div>

            </article>

        </section>

        <section class="admin-dashboard-grid">

            <article class="admin-panel admin-users-panel">

                <div class="admin-panel-header">

                    <div>
                        <span class="admin-label">
                            User management
                        </span>

                        <h2>Recent users</h2>
                    </div>

                    <a
                        href="admin-users.php"
                        class="admin-text-link"
                    >
                        View all
                        <i data-lucide="arrow-up-right"></i>
                    </a>

                </div>

                <div class="admin-table-wrapper">

                    <table class="admin-table">

                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody id="adminRecentUsers">

                            <tr data-user-name="Ayesha Rahman">

                                <td>
                                    <div class="admin-user">

                                        <span class="admin-user-avatar">
                                            AR
                                        </span>

                                        <div>
                                            <strong>Ayesha Rahman</strong>
                                            <small>ayesha@example.com</small>
                                        </div>

                                    </div>
                                </td>

                                <td>Student</td>

                                <td>
                                    <span class="admin-status active">
                                        Active
                                    </span>
                                </td>

                                <td>Today</td>

                                <td>

                                    <div class="crud-action-wrap">

                                        <button
                                            type="button"
                                            class="crud-action-trigger"
                                            aria-label="User actions"
                                        >
                                            <i data-lucide="ellipsis"></i>
                                        </button>

                                        <div class="crud-action-menu">

                                            <button
                                                type="button"
                                                class="admin-edit-user"
                                            >
                                                <i data-lucide="pencil"></i>
                                                Edit user
                                            </button>

                                            <button
                                                type="button"
                                                class="admin-toggle-user"
                                            >
                                                <i data-lucide="shield-check"></i>
                                                Change status
                                            </button>

                                            <button
                                                type="button"
                                                class="admin-delete-user danger"
                                            >
                                                <i data-lucide="trash-2"></i>
                                                Delete user
                                            </button>

                                        </div>

                                    </div>

                                </td>

                            </tr>

                            <tr data-user-name="Nafis Karim">

                                <td>
                                    <div class="admin-user">

                                        <span class="admin-user-avatar">
                                            NK
                                        </span>

                                        <div>
                                            <strong>Nafis Karim</strong>
                                            <small>nafis@example.com</small>
                                        </div>

                                    </div>
                                </td>

                                <td>Student</td>

                                <td>
                                    <span class="admin-status pending">
                                        Pending
                                    </span>
                                </td>

                                <td>Yesterday</td>

                                <td>

                                    <div class="crud-action-wrap">

                                        <button
                                            type="button"
                                            class="crud-action-trigger"
                                            aria-label="User actions"
                                        >
                                            <i data-lucide="ellipsis"></i>
                                        </button>

                                        <div class="crud-action-menu">

                                            <button
                                                type="button"
                                                class="admin-edit-user"
                                            >
                                                <i data-lucide="pencil"></i>
                                                Edit user
                                            </button>

                                            <button
                                                type="button"
                                                class="admin-toggle-user"
                                            >
                                                <i data-lucide="shield-check"></i>
                                                Change status
                                            </button>

                                            <button
                                                type="button"
                                                class="admin-delete-user danger"
                                            >
                                                <i data-lucide="trash-2"></i>
                                                Delete user
                                            </button>

                                        </div>

                                    </div>

                                </td>

                            </tr>

                            <tr data-user-name="Mehedi Hasan">

                                <td>
                                    <div class="admin-user">

                                        <span class="admin-user-avatar">
                                            MH
                                        </span>

                                        <div>
                                            <strong>Mehedi Hasan</strong>
                                            <small>mehedi@example.com</small>
                                        </div>

                                    </div>
                                </td>

                                <td>Moderator</td>

                                <td>
                                    <span class="admin-status suspended">
                                        Suspended
                                    </span>
                                </td>

                                <td>2 days ago</td>

                                <td>

                                    <div class="crud-action-wrap">

                                        <button
                                            type="button"
                                            class="crud-action-trigger"
                                            aria-label="User actions"
                                        >
                                            <i data-lucide="ellipsis"></i>
                                        </button>

                                        <div class="crud-action-menu">

                                            <button
                                                type="button"
                                                class="admin-edit-user"
                                            >
                                                <i data-lucide="pencil"></i>
                                                Edit user
                                            </button>

                                            <button
                                                type="button"
                                                class="admin-toggle-user"
                                            >
                                                <i data-lucide="shield-check"></i>
                                                Change status
                                            </button>

                                            <button
                                                type="button"
                                                class="admin-delete-user danger"
                                            >
                                                <i data-lucide="trash-2"></i>
                                                Delete user
                                            </button>

                                        </div>

                                    </div>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </article>

            <aside class="admin-right-column">

                <article class="admin-panel">

                    <div class="admin-panel-header">

                        <div>
                            <span class="admin-label">
                                Content activity
                            </span>

                            <h2>Recent uploads</h2>
                        </div>

                    </div>

                    <div class="admin-upload-list">

                        <div class="admin-upload-item">

                            <span class="admin-file-badge pdf">
                                PDF
                            </span>

                            <div>
                                <strong>Testing Strategy Notes</strong>

                                <small>
                                    Software Engineering · 3.2 MB
                                </small>
                            </div>

                            <span class="admin-status active">
                                Ready
                            </span>

                        </div>

                        <div class="admin-upload-item">

                            <span class="admin-file-badge docx">
                                DOCX
                            </span>

                            <div>
                                <strong>Calculus Week 8</strong>

                                <small>
                                    Calculus · 1.8 MB
                                </small>
                            </div>

                            <span class="admin-status pending">
                                Processing
                            </span>

                        </div>

                        <div class="admin-upload-item">

                            <span class="admin-file-badge pdf">
                                PDF
                            </span>

                            <div>
                                <strong>Software Architecture</strong>

                                <small>
                                    Software Engineering · 4.1 MB
                                </small>
                            </div>

                            <span class="admin-status active">
                                Ready
                            </span>

                        </div>

                    </div>

                </article>

                <article class="admin-panel">

                    <div class="admin-panel-header">

                        <div>
                            <span class="admin-label">
                                Shortcuts
                            </span>

                            <h2>Quick management</h2>
                        </div>

                    </div>

                    <div class="admin-quick-grid">

                        <a href="admin-users.php?action=create">
                            <i data-lucide="user-plus"></i>
                            <span>Add user</span>
                        </a>

                        <a href="admin-courses.php?action=create">
                            <i data-lucide="book-plus"></i>
                            <span>Create course</span>
                        </a>

                        <a href="admin-content.php">
                            <i data-lucide="file-search"></i>
                            <span>Review uploads</span>
                        </a>

                        <a href="admin-reports.php">
                            <i data-lucide="chart-no-axes-combined"></i>
                            <span>View reports</span>
                        </a>

                    </div>

                </article>

            </aside>

        </section>

    </main>

</div>

<div
    class="admin-quick-modal"
    id="adminQuickModal"
>

    <div
        class="admin-quick-overlay"
        id="adminQuickOverlay"
    ></div>

    <div class="admin-quick-card">

        <div class="admin-quick-header">

            <div>
                <span class="admin-label">
                    Quick action
                </span>

                <h2>Choose a management task</h2>

                <p>
                    Open one of the admin management modules.
                </p>
            </div>

            <button
                type="button"
                class="admin-modal-close"
                id="closeAdminQuickModal"
                aria-label="Close quick action modal"
            >
                <i data-lucide="x"></i>
            </button>

        </div>

        <div class="admin-quick-grid modal-grid">

            <a href="admin-users.php?action=create">
                <i data-lucide="user-plus"></i>
                <span>Add user</span>
            </a>

            <a href="admin-courses.php?action=create">
                <i data-lucide="book-plus"></i>
                <span>Create course</span>
            </a>

            <a href="admin-content.php">
                <i data-lucide="file-search"></i>
                <span>Review content</span>
            </a>

            <a href="admin-reports.php">
                <i data-lucide="file-chart-column"></i>
                <span>Generate report</span>
            </a>

        </div>

    </div>

</div>

<?php include("../components/confirm-modal.php"); ?>
<?php include("../components/toast.php"); ?>

<script src="../assets/js/crud.js?v=10"></script>
<script src="../assets/js/admin.js?v=10"></script>

<script>
    lucide.createIcons();
</script>

</body>
</html>