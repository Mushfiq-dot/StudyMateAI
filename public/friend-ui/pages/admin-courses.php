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

    <title>Course Management | StudyMate Admin</title>

    <link
        rel="stylesheet"
        href="../assets/css/admin.css?v=12"
    >

    <link
        rel="stylesheet"
        href="../assets/css/admin-courses.css?v=1"
    >

    <link
        rel="stylesheet"
        href="../assets/css/crud.css?v=12"
    >

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<div class="admin-layout">

    <?php include("../components/admin-sidebar.php"); ?>

    <main class="admin-main">

        <!-- Page header -->
        <header class="admin-header">

            <div>
                <span class="admin-label">
                    Course management
                </span>

                <h1>Manage courses</h1>

                <p>
                    Create courses, update academic details,
                    manage course visibility, and review activity.
                </p>
            </div>

            <div class="admin-header-actions">

                <button
                    type="button"
                    class="admin-outline-button"
                    id="exportCoursesButton"
                >
                    <i data-lucide="download"></i>
                    Export
                </button>

                <button
                    type="button"
                    class="admin-primary-button"
                    id="openAdminCourseModal"
                >
                    <i data-lucide="book-plus"></i>
                    Add course
                </button>

            </div>

        </header>

        <!-- Course summary -->
        <section class="admin-course-summary">

            <article>

                <span class="admin-stat-icon teal">
                    <i data-lucide="book-open"></i>
                </span>

                <div>
                    <small>Total courses</small>
                    <strong id="totalAdminCourses">
                        4
                    </strong>
                </div>

            </article>

            <article>

                <span class="admin-stat-icon blue">
                    <i data-lucide="circle-check"></i>
                </span>

                <div>
                    <small>Active courses</small>
                    <strong id="activeAdminCourses">
                        2
                    </strong>
                </div>

            </article>

            <article>

                <span class="admin-stat-icon coral">
                    <i data-lucide="archive"></i>
                </span>

                <div>
                    <small>Archived courses</small>
                    <strong id="archivedAdminCourses">
                        1
                    </strong>
                </div>

            </article>

            <article>

                <span class="admin-stat-icon violet">
                    <i data-lucide="clock-3"></i>
                </span>

                <div>
                    <small>Draft courses</small>
                    <strong id="draftAdminCourses">
                        1
                    </strong>
                </div>

            </article>

        </section>

        <!-- Search and filters -->
        <section class="admin-courses-toolbar">

            <div class="admin-courses-search">

                <i data-lucide="search"></i>

                <input
                    type="search"
                    id="adminCourseSearch"
                    placeholder="Search by course name or code..."
                >

            </div>

            <div class="admin-courses-filters">

                <select id="adminSemesterFilter">
                    <option value="all">
                        All semesters
                    </option>

                    <option value="Summer 2026">
                        Summer 2026
                    </option>

                    <option value="Spring 2026">
                        Spring 2026
                    </option>

                    <option value="Fall 2025">
                        Fall 2025
                    </option>
                </select>

                <select id="adminCourseStatusFilter">
                    <option value="all">
                        All statuses
                    </option>

                    <option value="active">
                        Active
                    </option>

                    <option value="draft">
                        Draft
                    </option>

                    <option value="archived">
                        Archived
                    </option>
                </select>

            </div>

        </section>

        <!-- Courses panel -->
        <section class="admin-panel admin-courses-page-panel">

            <div class="admin-panel-header">

                <div>
                    <span class="admin-label">
                        Academic catalogue
                    </span>

                    <h2>All courses</h2>
                </div>

                <span
                    class="admin-course-result-count"
                    id="adminCourseResultCount"
                >
                    4 courses
                </span>

            </div>

            <div
                class="admin-course-grid"
                id="adminCourseGrid"
            >

                <!-- Course 1 -->
                <article
                    class="admin-course-card"
                    data-course-name="Software Engineering"
                    data-course-code="CSE327"
                    data-course-semester="Summer 2026"
                    data-course-status="active"
                    data-course-instructor="Dr. Sarah Ahmed"
                    data-course-description="Software architecture, design patterns, testing, teamwork, and project management."
                    data-course-students="124"
                    data-course-documents="18"
                >

                    <div class="admin-course-card-top">

                        <span class="admin-course-code teal">
                            CSE327
                        </span>

                        <div class="crud-action-wrap">

                            <button
                                type="button"
                                class="crud-action-trigger"
                                aria-label="Course actions"
                            >
                                <i data-lucide="ellipsis"></i>
                            </button>

                            <div class="crud-action-menu">

                                <button
                                    type="button"
                                    class="edit-admin-course-action"
                                >
                                    <i data-lucide="pencil"></i>
                                    Edit course
                                </button>

                                <button
                                    type="button"
                                    class="rename-admin-course-action"
                                >
                                    <i data-lucide="type"></i>
                                    Rename course
                                </button>

                                <button
                                    type="button"
                                    class="duplicate-admin-course-action"
                                >
                                    <i data-lucide="copy"></i>
                                    Duplicate course
                                </button>

                                <button
                                    type="button"
                                    class="toggle-admin-course-action"
                                >
                                    <i data-lucide="archive"></i>
                                    Change status
                                </button>

                                <button
                                    type="button"
                                    class="delete-admin-course-action danger"
                                >
                                    <i data-lucide="trash-2"></i>
                                    Delete course
                                </button>

                            </div>

                        </div>

                    </div>

                    <div class="admin-course-card-content">

                        <div class="admin-course-title-row">

                            <h3>
                                Software Engineering
                            </h3>

                            <span class="admin-course-status active">
                                Active
                            </span>

                        </div>

                        <p>
                            Software architecture, design patterns,
                            testing, teamwork, and project management.
                        </p>

                    </div>

                    <div class="admin-course-details">

                        <span>
                            <i data-lucide="calendar-days"></i>
                            <strong class="admin-course-semester">
                                Summer 2026
                            </strong>
                        </span>

                        <span>
                            <i data-lucide="user-round"></i>
                            <strong class="admin-course-instructor">
                                Dr. Sarah Ahmed
                            </strong>
                        </span>

                    </div>

                    <div class="admin-course-metrics">

                        <div>
                            <small>Students</small>
                            <strong class="admin-course-students">
                                124
                            </strong>
                        </div>

                        <div>
                            <small>Documents</small>
                            <strong class="admin-course-documents">
                                18
                            </strong>
                        </div>

                    </div>

                    <div class="admin-course-card-actions">

                        <button
                            type="button"
                            class="admin-course-view-button"
                        >
                            <i data-lucide="eye"></i>
                            View details
                        </button>

                        <button
                            type="button"
                            class="admin-course-edit-button"
                        >
                            <i data-lucide="pencil"></i>
                            Edit
                        </button>

                    </div>

                </article>

                <!-- Course 2 -->
                <article
                    class="admin-course-card"
                    data-course-name="Calculus"
                    data-course-code="MAT120"
                    data-course-semester="Spring 2026"
                    data-course-status="active"
                    data-course-instructor="Prof. Karim Hasan"
                    data-course-description="Limits, differentiation, integration, applications, and mathematical problem solving."
                    data-course-students="98"
                    data-course-documents="22"
                >

                    <div class="admin-course-card-top">

                        <span class="admin-course-code violet">
                            MAT120
                        </span>

                        <div class="crud-action-wrap">

                            <button
                                type="button"
                                class="crud-action-trigger"
                                aria-label="Course actions"
                            >
                                <i data-lucide="ellipsis"></i>
                            </button>

                            <div class="crud-action-menu">

                                <button
                                    type="button"
                                    class="edit-admin-course-action"
                                >
                                    <i data-lucide="pencil"></i>
                                    Edit course
                                </button>

                                <button
                                    type="button"
                                    class="rename-admin-course-action"
                                >
                                    <i data-lucide="type"></i>
                                    Rename course
                                </button>

                                <button
                                    type="button"
                                    class="duplicate-admin-course-action"
                                >
                                    <i data-lucide="copy"></i>
                                    Duplicate course
                                </button>

                                <button
                                    type="button"
                                    class="toggle-admin-course-action"
                                >
                                    <i data-lucide="archive"></i>
                                    Change status
                                </button>

                                <button
                                    type="button"
                                    class="delete-admin-course-action danger"
                                >
                                    <i data-lucide="trash-2"></i>
                                    Delete course
                                </button>

                            </div>

                        </div>

                    </div>

                    <div class="admin-course-card-content">

                        <div class="admin-course-title-row">

                            <h3>
                                Calculus
                            </h3>

                            <span class="admin-course-status active">
                                Active
                            </span>

                        </div>

                        <p>
                            Limits, differentiation, integration,
                            applications, and mathematical problem solving.
                        </p>

                    </div>

                    <div class="admin-course-details">

                        <span>
                            <i data-lucide="calendar-days"></i>
                            <strong class="admin-course-semester">
                                Spring 2026
                            </strong>
                        </span>

                        <span>
                            <i data-lucide="user-round"></i>
                            <strong class="admin-course-instructor">
                                Prof. Karim Hasan
                            </strong>
                        </span>

                    </div>

                    <div class="admin-course-metrics">

                        <div>
                            <small>Students</small>
                            <strong class="admin-course-students">
                                98
                            </strong>
                        </div>

                        <div>
                            <small>Documents</small>
                            <strong class="admin-course-documents">
                                22
                            </strong>
                        </div>

                    </div>

                    <div class="admin-course-card-actions">

                        <button
                            type="button"
                            class="admin-course-view-button"
                        >
                            <i data-lucide="eye"></i>
                            View details
                        </button>

                        <button
                            type="button"
                            class="admin-course-edit-button"
                        >
                            <i data-lucide="pencil"></i>
                            Edit
                        </button>

                    </div>

                </article>

                <!-- Course 3 -->
                <article
                    class="admin-course-card"
                    data-course-name="Computer Networks"
                    data-course-code="CSE421"
                    data-course-semester="Summer 2026"
                    data-course-status="draft"
                    data-course-instructor="Dr. Fahim Chowdhury"
                    data-course-description="Network models, protocols, routing, addressing, security, and distributed communication."
                    data-course-students="0"
                    data-course-documents="5"
                >

                    <div class="admin-course-card-top">

                        <span class="admin-course-code blue">
                            CSE421
                        </span>

                        <div class="crud-action-wrap">

                            <button
                                type="button"
                                class="crud-action-trigger"
                                aria-label="Course actions"
                            >
                                <i data-lucide="ellipsis"></i>
                            </button>

                            <div class="crud-action-menu">

                                <button
                                    type="button"
                                    class="edit-admin-course-action"
                                >
                                    <i data-lucide="pencil"></i>
                                    Edit course
                                </button>

                                <button
                                    type="button"
                                    class="rename-admin-course-action"
                                >
                                    <i data-lucide="type"></i>
                                    Rename course
                                </button>

                                <button
                                    type="button"
                                    class="duplicate-admin-course-action"
                                >
                                    <i data-lucide="copy"></i>
                                    Duplicate course
                                </button>

                                <button
                                    type="button"
                                    class="toggle-admin-course-action"
                                >
                                    <i data-lucide="archive"></i>
                                    Change status
                                </button>

                                <button
                                    type="button"
                                    class="delete-admin-course-action danger"
                                >
                                    <i data-lucide="trash-2"></i>
                                    Delete course
                                </button>

                            </div>

                        </div>

                    </div>

                    <div class="admin-course-card-content">

                        <div class="admin-course-title-row">

                            <h3>
                                Computer Networks
                            </h3>

                            <span class="admin-course-status draft">
                                Draft
                            </span>

                        </div>

                        <p>
                            Network models, protocols, routing,
                            addressing, security, and distributed communication.
                        </p>

                    </div>

                    <div class="admin-course-details">

                        <span>
                            <i data-lucide="calendar-days"></i>
                            <strong class="admin-course-semester">
                                Summer 2026
                            </strong>
                        </span>

                        <span>
                            <i data-lucide="user-round"></i>
                            <strong class="admin-course-instructor">
                                Dr. Fahim Chowdhury
                            </strong>
                        </span>

                    </div>

                    <div class="admin-course-metrics">

                        <div>
                            <small>Students</small>
                            <strong class="admin-course-students">
                                0
                            </strong>
                        </div>

                        <div>
                            <small>Documents</small>
                            <strong class="admin-course-documents">
                                5
                            </strong>
                        </div>

                    </div>

                    <div class="admin-course-card-actions">

                        <button
                            type="button"
                            class="admin-course-view-button"
                        >
                            <i data-lucide="eye"></i>
                            View details
                        </button>

                        <button
                            type="button"
                            class="admin-course-edit-button"
                        >
                            <i data-lucide="pencil"></i>
                            Edit
                        </button>

                    </div>

                </article>

                <!-- Course 4 -->
                <article
                    class="admin-course-card"
                    data-course-name="Introduction to Programming"
                    data-course-code="CSE110"
                    data-course-semester="Fall 2025"
                    data-course-status="archived"
                    data-course-instructor="Ms. Nadia Islam"
                    data-course-description="Programming fundamentals, problem solving, variables, conditions, loops, functions, and arrays."
                    data-course-students="86"
                    data-course-documents="14"
                >

                    <div class="admin-course-card-top">

                        <span class="admin-course-code coral">
                            CSE110
                        </span>

                        <div class="crud-action-wrap">

                            <button
                                type="button"
                                class="crud-action-trigger"
                                aria-label="Course actions"
                            >
                                <i data-lucide="ellipsis"></i>
                            </button>

                            <div class="crud-action-menu">

                                <button
                                    type="button"
                                    class="edit-admin-course-action"
                                >
                                    <i data-lucide="pencil"></i>
                                    Edit course
                                </button>

                                <button
                                    type="button"
                                    class="rename-admin-course-action"
                                >
                                    <i data-lucide="type"></i>
                                    Rename course
                                </button>

                                <button
                                    type="button"
                                    class="duplicate-admin-course-action"
                                >
                                    <i data-lucide="copy"></i>
                                    Duplicate course
                                </button>

                                <button
                                    type="button"
                                    class="toggle-admin-course-action"
                                >
                                    <i data-lucide="archive"></i>
                                    Change status
                                </button>

                                <button
                                    type="button"
                                    class="delete-admin-course-action danger"
                                >
                                    <i data-lucide="trash-2"></i>
                                    Delete course
                                </button>

                            </div>

                        </div>

                    </div>

                    <div class="admin-course-card-content">

                        <div class="admin-course-title-row">

                            <h3>
                                Introduction to Programming
                            </h3>

                            <span class="admin-course-status archived">
                                Archived
                            </span>

                        </div>

                        <p>
                            Programming fundamentals, problem solving,
                            variables, conditions, loops, functions, and arrays.
                        </p>

                    </div>

                    <div class="admin-course-details">

                        <span>
                            <i data-lucide="calendar-days"></i>
                            <strong class="admin-course-semester">
                                Fall 2025
                            </strong>
                        </span>

                        <span>
                            <i data-lucide="user-round"></i>
                            <strong class="admin-course-instructor">
                                Ms. Nadia Islam
                            </strong>
                        </span>

                    </div>

                    <div class="admin-course-metrics">

                        <div>
                            <small>Students</small>
                            <strong class="admin-course-students">
                                86
                            </strong>
                        </div>

                        <div>
                            <small>Documents</small>
                            <strong class="admin-course-documents">
                                14
                            </strong>
                        </div>

                    </div>

                    <div class="admin-course-card-actions">

                        <button
                            type="button"
                            class="admin-course-view-button"
                        >
                            <i data-lucide="eye"></i>
                            View details
                        </button>

                        <button
                            type="button"
                            class="admin-course-edit-button"
                        >
                            <i data-lucide="pencil"></i>
                            Edit
                        </button>

                    </div>

                </article>

            </div>

            <!-- Empty state -->
            <div
                class="admin-course-empty-state"
                id="adminCourseEmptyState"
                hidden
            >
                <i data-lucide="book-x"></i>

                <strong>
                    No courses found
                </strong>

                <p>
                    Try changing the search or filter options.
                </p>
            </div>

        </section>

    </main>

</div>

<!-- Add/Edit Course Modal -->
<div
    class="admin-course-modal"
    id="adminCourseModal"
>

    <div
        class="admin-course-modal-overlay"
        id="adminCourseModalOverlay"
    ></div>

    <div class="admin-course-modal-card">

        <div class="admin-course-modal-header">

            <div>
                <span class="admin-label">
                    Course management
                </span>

                <h2 id="adminCourseModalTitle">
                    Add a new course
                </h2>

                <p id="adminCourseModalDescription">
                    Create a frontend course record.
                </p>
            </div>

            <button
                type="button"
                class="admin-modal-close"
                id="closeAdminCourseModal"
                aria-label="Close course modal"
            >
                <i data-lucide="x"></i>
            </button>

        </div>

        <form id="adminCourseForm">

            <div class="admin-course-form-grid">

                <div class="admin-course-form-group">

                    <label for="adminCourseCode">
                        Course code
                    </label>

                    <input
                        type="text"
                        id="adminCourseCode"
                        placeholder="Example: CSE327"
                        required
                    >

                </div>

                <div class="admin-course-form-group">

                    <label for="adminCourseName">
                        Course name
                    </label>

                    <input
                        type="text"
                        id="adminCourseName"
                        placeholder="Example: Software Engineering"
                        required
                    >

                </div>

            </div>

            <div class="admin-course-form-grid">

                <div class="admin-course-form-group">

                    <label for="adminCourseSemester">
                        Semester
                    </label>

                    <select
                        id="adminCourseSemester"
                        required
                    >
                        <option value="">
                            Select semester
                        </option>

                        <option value="Summer 2026">
                            Summer 2026
                        </option>

                        <option value="Spring 2026">
                            Spring 2026
                        </option>

                        <option value="Fall 2025">
                            Fall 2025
                        </option>
                    </select>

                </div>

                <div class="admin-course-form-group">

                    <label for="adminCourseStatus">
                        Status
                    </label>

                    <select
                        id="adminCourseStatus"
                        required
                    >
                        <option value="active">
                            Active
                        </option>

                        <option value="draft">
                            Draft
                        </option>

                        <option value="archived">
                            Archived
                        </option>
                    </select>

                </div>

            </div>

            <div class="admin-course-form-group">

                <label for="adminCourseInstructor">
                    Instructor
                </label>

                <input
                    type="text"
                    id="adminCourseInstructor"
                    placeholder="Example: Dr. Sarah Ahmed"
                    required
                >

            </div>

            <div class="admin-course-form-group">

                <label for="adminCourseDescription">
                    Description
                </label>

                <textarea
                    id="adminCourseDescription"
                    rows="5"
                    placeholder="Write a short course description..."
                    required
                ></textarea>

            </div>

            <div class="admin-course-form-grid">

                <div class="admin-course-form-group">

                    <label for="adminCourseStudents">
                        Student count
                    </label>

                    <input
                        type="number"
                        id="adminCourseStudents"
                        min="0"
                        value="0"
                        required
                    >

                </div>

                <div class="admin-course-form-group">

                    <label for="adminCourseDocuments">
                        Document count
                    </label>

                    <input
                        type="number"
                        id="adminCourseDocuments"
                        min="0"
                        value="0"
                        required
                    >

                </div>

            </div>

            <div class="admin-course-modal-actions">

                <button
                    type="button"
                    class="admin-course-cancel-button"
                    id="cancelAdminCourseModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="admin-course-save-button"
                >
                    <i data-lucide="save"></i>

                    <span id="adminCourseSubmitText">
                        Save course
                    </span>
                </button>

            </div>

        </form>

    </div>

</div>

<?php include("../components/confirm-modal.php"); ?>
<?php include("../components/toast.php"); ?>

<script src="../assets/js/crud.js?v=12"></script>
<script src="../assets/js/admin-courses.js?v=1"></script>

<script>
    lucide.createIcons();
</script>

</body>
</html>