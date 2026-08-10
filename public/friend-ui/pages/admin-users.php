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

    <title>User Management | StudyMate Admin</title>

    <link
        rel="stylesheet"
        href="../assets/css/admin.css?v=11"
    >

    <link
        rel="stylesheet"
        href="../assets/css/admin-users.css?v=1"
    >

    <link
        rel="stylesheet"
        href="../assets/css/crud.css?v=11"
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
                    User management
                </span>

                <h1>Manage users</h1>

                <p>
                    Add users, update roles, manage account status,
                    and review registered members.
                </p>
            </div>

            <div class="admin-header-actions">

                <button
                    type="button"
                    class="admin-outline-button"
                    id="exportUsersButton"
                >
                    <i data-lucide="download"></i>
                    Export
                </button>

                <button
                    type="button"
                    class="admin-primary-button"
                    id="openUserModal"
                >
                    <i data-lucide="user-plus"></i>
                    Add user
                </button>

            </div>

        </header>

        <section class="admin-user-summary">

            <article>
                <span class="admin-stat-icon teal">
                    <i data-lucide="users"></i>
                </span>

                <div>
                    <small>Total users</small>
                    <strong id="totalAdminUsers">4</strong>
                </div>
            </article>

            <article>
                <span class="admin-stat-icon blue">
                    <i data-lucide="user-check"></i>
                </span>

                <div>
                    <small>Active users</small>
                    <strong id="activeAdminUsers">2</strong>
                </div>
            </article>

            <article>
                <span class="admin-stat-icon coral">
                    <i data-lucide="clock-3"></i>
                </span>

                <div>
                    <small>Pending users</small>
                    <strong id="pendingAdminUsers">1</strong>
                </div>
            </article>

            <article>
                <span class="admin-stat-icon violet">
                    <i data-lucide="user-x"></i>
                </span>

                <div>
                    <small>Suspended users</small>
                    <strong id="suspendedAdminUsers">1</strong>
                </div>
            </article>

        </section>

        <section class="admin-users-toolbar">

            <div class="admin-users-search">

                <i data-lucide="search"></i>

                <input
                    type="search"
                    id="adminUserSearch"
                    placeholder="Search by name or email..."
                >

            </div>

            <div class="admin-users-filters">

                <select id="adminRoleFilter">
                    <option value="all">All roles</option>
                    <option value="student">Student</option>
                    <option value="moderator">Moderator</option>
                    <option value="admin">Admin</option>
                </select>

                <select id="adminStatusFilter">
                    <option value="all">All statuses</option>
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                    <option value="suspended">Suspended</option>
                </select>

            </div>

        </section>

        <section class="admin-panel admin-users-page-panel">

            <div class="admin-panel-header">

                <div>
                    <span class="admin-label">
                        Registered accounts
                    </span>

                    <h2>All users</h2>
                </div>

                <span
                    class="admin-user-result-count"
                    id="adminUserResultCount"
                >
                    4 users
                </span>

            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table admin-users-table">

                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Last active</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody id="adminUsersTable">

                        <tr
                            data-user-name="Ayesha Rahman"
                            data-user-email="ayesha@example.com"
                            data-user-role="student"
                            data-user-status="active"
                        >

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

                            <td>
                                <span class="admin-role-badge student">
                                    Student
                                </span>
                            </td>

                            <td>
                                <span class="admin-status active">
                                    Active
                                </span>
                            </td>

                            <td>Aug 6, 2026</td>
                            <td>10 minutes ago</td>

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
                                            class="edit-admin-user-action"
                                        >
                                            <i data-lucide="pencil"></i>
                                            Edit user
                                        </button>

                                        <button
                                            type="button"
                                            class="toggle-admin-user-action"
                                        >
                                            <i data-lucide="shield-check"></i>
                                            Change status
                                        </button>

                                        <button
                                            type="button"
                                            class="duplicate-admin-user-action"
                                        >
                                            <i data-lucide="copy"></i>
                                            Duplicate
                                        </button>

                                        <button
                                            type="button"
                                            class="delete-admin-user-action danger"
                                        >
                                            <i data-lucide="trash-2"></i>
                                            Delete user
                                        </button>

                                    </div>

                                </div>

                            </td>

                        </tr>

                        <tr
                            data-user-name="Nafis Karim"
                            data-user-email="nafis@example.com"
                            data-user-role="student"
                            data-user-status="pending"
                        >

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

                            <td>
                                <span class="admin-role-badge student">
                                    Student
                                </span>
                            </td>

                            <td>
                                <span class="admin-status pending">
                                    Pending
                                </span>
                            </td>

                            <td>Aug 5, 2026</td>
                            <td>Never</td>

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
                                            class="edit-admin-user-action"
                                        >
                                            <i data-lucide="pencil"></i>
                                            Edit user
                                        </button>

                                        <button
                                            type="button"
                                            class="toggle-admin-user-action"
                                        >
                                            <i data-lucide="shield-check"></i>
                                            Change status
                                        </button>

                                        <button
                                            type="button"
                                            class="duplicate-admin-user-action"
                                        >
                                            <i data-lucide="copy"></i>
                                            Duplicate
                                        </button>

                                        <button
                                            type="button"
                                            class="delete-admin-user-action danger"
                                        >
                                            <i data-lucide="trash-2"></i>
                                            Delete user
                                        </button>

                                    </div>

                                </div>

                            </td>

                        </tr>

                        <tr
                            data-user-name="Mehedi Hasan"
                            data-user-email="mehedi@example.com"
                            data-user-role="moderator"
                            data-user-status="suspended"
                        >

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

                            <td>
                                <span class="admin-role-badge moderator">
                                    Moderator
                                </span>
                            </td>

                            <td>
                                <span class="admin-status suspended">
                                    Suspended
                                </span>
                            </td>

                            <td>Aug 2, 2026</td>
                            <td>3 days ago</td>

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
                                            class="edit-admin-user-action"
                                        >
                                            <i data-lucide="pencil"></i>
                                            Edit user
                                        </button>

                                        <button
                                            type="button"
                                            class="toggle-admin-user-action"
                                        >
                                            <i data-lucide="shield-check"></i>
                                            Change status
                                        </button>

                                        <button
                                            type="button"
                                            class="duplicate-admin-user-action"
                                        >
                                            <i data-lucide="copy"></i>
                                            Duplicate
                                        </button>

                                        <button
                                            type="button"
                                            class="delete-admin-user-action danger"
                                        >
                                            <i data-lucide="trash-2"></i>
                                            Delete user
                                        </button>

                                    </div>

                                </div>

                            </td>

                        </tr>

                        <tr
                            data-user-name="Raisa Zahin"
                            data-user-email="raisazahin1708@gmail.com"
                            data-user-role="admin"
                            data-user-status="active"
                        >

                            <td>
                                <div class="admin-user">

                                    <span class="admin-user-avatar">
                                        RZ
                                    </span>

                                    <div>
                                        <strong>Raisa Zahin</strong>
                                        <small>raisazahin1708@gmail.com</small>
                                    </div>

                                </div>
                            </td>

                            <td>
                                <span class="admin-role-badge admin">
                                    Admin
                                </span>
                            </td>

                            <td>
                                <span class="admin-status active">
                                    Active
                                </span>
                            </td>

                            <td>Aug 1, 2026</td>
                            <td>Now</td>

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
                                            class="edit-admin-user-action"
                                        >
                                            <i data-lucide="pencil"></i>
                                            Edit user
                                        </button>

                                        <button
                                            type="button"
                                            class="toggle-admin-user-action"
                                        >
                                            <i data-lucide="shield-check"></i>
                                            Change status
                                        </button>

                                        <button
                                            type="button"
                                            class="duplicate-admin-user-action"
                                        >
                                            <i data-lucide="copy"></i>
                                            Duplicate
                                        </button>

                                        <button
                                            type="button"
                                            class="delete-admin-user-action danger"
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

            <div
                class="admin-empty-state"
                id="adminUsersEmptyState"
                hidden
            >
                <i data-lucide="users-round"></i>
                <strong>No users found</strong>
                <p>Try changing the search or filter options.</p>
            </div>

        </section>

    </main>

</div>

<!-- Add/Edit User Modal -->
<div
    class="admin-user-modal"
    id="adminUserModal"
>

    <div
        class="admin-user-modal-overlay"
        id="adminUserModalOverlay"
    ></div>

    <div class="admin-user-modal-card">

        <div class="admin-user-modal-header">

            <div>
                <span class="admin-label">
                    Account management
                </span>

                <h2 id="adminUserModalTitle">
                    Add a new user
                </h2>

                <p id="adminUserModalDescription">
                    Create a frontend user record.
                </p>
            </div>

            <button
                type="button"
                class="admin-modal-close"
                id="closeAdminUserModal"
                aria-label="Close user modal"
            >
                <i data-lucide="x"></i>
            </button>

        </div>

        <form id="adminUserForm">

            <div class="admin-user-form-grid">

                <div class="admin-user-form-group">

                    <label for="adminUserName">
                        Full name
                    </label>

                    <input
                        type="text"
                        id="adminUserName"
                        placeholder="Example: Rahim Ahmed"
                        required
                    >

                </div>

                <div class="admin-user-form-group">

                    <label for="adminUserEmail">
                        Email address
                    </label>

                    <input
                        type="email"
                        id="adminUserEmail"
                        placeholder="user@example.com"
                        required
                    >

                </div>

            </div>

            <div class="admin-user-form-grid">

                <div class="admin-user-form-group">

                    <label for="adminUserRole">
                        Role
                    </label>

                    <select
                        id="adminUserRole"
                        required
                    >
                        <option value="student">Student</option>
                        <option value="moderator">Moderator</option>
                        <option value="admin">Admin</option>
                    </select>

                </div>

                <div class="admin-user-form-group">

                    <label for="adminUserStatus">
                        Status
                    </label>

                    <select
                        id="adminUserStatus"
                        required
                    >
                        <option value="active">Active</option>
                        <option value="pending">Pending</option>
                        <option value="suspended">Suspended</option>
                    </select>

                </div>

            </div>

            <div class="admin-user-modal-actions">

                <button
                    type="button"
                    class="admin-user-cancel-button"
                    id="cancelAdminUserModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="admin-user-save-button"
                >
                    <i data-lucide="save"></i>

                    <span id="adminUserSubmitText">
                        Save user
                    </span>
                </button>

            </div>

        </form>

    </div>

</div>

<?php include("../components/confirm-modal.php"); ?>
<?php include("../components/toast.php"); ?>

<script src="../assets/js/crud.js?v=11"></script>
<script src="../assets/js/admin-users.js?v=1"></script>

<script>
    lucide.createIcons();
</script>

</body>
</html>