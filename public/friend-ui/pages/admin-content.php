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

    <title>Content Management | StudyMate Admin</title>

    <link
        rel="stylesheet"
        href="../assets/css/admin.css?v=13"
    >

    <link
        rel="stylesheet"
        href="../assets/css/admin-content.css?v=1"
    >

    <link
        rel="stylesheet"
        href="../assets/css/crud.css?v=13"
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
                    Content management
                </span>

                <h1>Manage content</h1>

                <p>
                    Review uploaded documents, manage processing status,
                    approve study materials, and remove invalid content.
                </p>
            </div>

            <div class="admin-header-actions">

                <button
                    type="button"
                    class="admin-outline-button"
                    id="exportContentButton"
                >
                    <i data-lucide="download"></i>
                    Export
                </button>

                <button
                    type="button"
                    class="admin-primary-button"
                    id="openAdminContentModal"
                >
                    <i data-lucide="file-plus-2"></i>
                    Add content
                </button>

            </div>

        </header>

        <!-- Summary cards -->
        <section class="admin-content-summary">

            <article>

                <span class="admin-stat-icon teal">
                    <i data-lucide="files"></i>
                </span>

                <div>
                    <small>Total content</small>
                    <strong id="totalAdminContent">
                        4
                    </strong>
                </div>

            </article>

            <article>

                <span class="admin-stat-icon blue">
                    <i data-lucide="circle-check"></i>
                </span>

                <div>
                    <small>Approved</small>
                    <strong id="approvedAdminContent">
                        2
                    </strong>
                </div>

            </article>

            <article>

                <span class="admin-stat-icon coral">
                    <i data-lucide="clock-3"></i>
                </span>

                <div>
                    <small>Processing</small>
                    <strong id="processingAdminContent">
                        1
                    </strong>
                </div>

            </article>

            <article>

                <span class="admin-stat-icon violet">
                    <i data-lucide="circle-x"></i>
                </span>

                <div>
                    <small>Rejected</small>
                    <strong id="rejectedAdminContent">
                        1
                    </strong>
                </div>

            </article>

        </section>

        <!-- Search and filters -->
        <section class="admin-content-toolbar">

            <div class="admin-content-search">

                <i data-lucide="search"></i>

                <input
                    type="search"
                    id="adminContentSearch"
                    placeholder="Search by title, course, or uploader..."
                >

            </div>

            <div class="admin-content-filters">

                <select id="adminContentTypeFilter">
                    <option value="all">
                        All types
                    </option>

                    <option value="pdf">
                        PDF
                    </option>

                    <option value="docx">
                        DOCX
                    </option>

                    <option value="slides">
                        Slides
                    </option>
                </select>

                <select id="adminContentCourseFilter">
                    <option value="all">
                        All courses
                    </option>

                    <option value="Software Engineering">
                        Software Engineering
                    </option>

                    <option value="Calculus">
                        Calculus
                    </option>

                    <option value="Computer Networks">
                        Computer Networks
                    </option>
                </select>

                <select id="adminContentStatusFilter">
                    <option value="all">
                        All statuses
                    </option>

                    <option value="approved">
                        Approved
                    </option>

                    <option value="processing">
                        Processing
                    </option>

                    <option value="rejected">
                        Rejected
                    </option>
                </select>

            </div>

        </section>

        <!-- Content table -->
        <section class="admin-panel admin-content-page-panel">

            <div class="admin-panel-header">

                <div>
                    <span class="admin-label">
                        Uploaded materials
                    </span>

                    <h2>All content</h2>
                </div>

                <span
                    class="admin-content-result-count"
                    id="adminContentResultCount"
                >
                    4 items
                </span>

            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table admin-content-table">

                    <thead>
                        <tr>
                            <th>Document</th>
                            <th>Course</th>
                            <th>Uploader</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Uploaded</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody id="adminContentTable">

                        <!-- Content 1 -->
                        <tr
                            data-content-title="Software Testing Notes"
                            data-content-course="Software Engineering"
                            data-content-uploader="Ayesha Rahman"
                            data-content-type="pdf"
                            data-content-status="approved"
                            data-content-size="3.2 MB"
                            data-content-description="Testing strategy, unit testing, integration testing, and validation notes."
                        >

                            <td>

                                <div class="admin-content-item">

                                    <span class="admin-content-file pdf">
                                        PDF
                                    </span>

                                    <div>
                                        <strong>
                                            Software Testing Notes
                                        </strong>

                                        <small>
                                            3.2 MB
                                        </small>
                                    </div>

                                </div>

                            </td>

                            <td>
                                Software Engineering
                            </td>

                            <td>
                                Ayesha Rahman
                            </td>

                            <td>
                                <span class="admin-content-type pdf">
                                    PDF
                                </span>
                            </td>

                            <td>
                                <span class="admin-content-status approved">
                                    Approved
                                </span>
                            </td>

                            <td>
                                Today
                            </td>

                            <td>

                                <div class="crud-action-wrap">

                                    <button
                                        type="button"
                                        class="crud-action-trigger"
                                        aria-label="Content actions"
                                    >
                                        <i data-lucide="ellipsis"></i>
                                    </button>

                                    <div class="crud-action-menu">

                                        <button
                                            type="button"
                                            class="view-admin-content-action"
                                        >
                                            <i data-lucide="eye"></i>
                                            View details
                                        </button>

                                        <button
                                            type="button"
                                            class="edit-admin-content-action"
                                        >
                                            <i data-lucide="pencil"></i>
                                            Edit details
                                        </button>

                                        <button
                                            type="button"
                                            class="rename-admin-content-action"
                                        >
                                            <i data-lucide="type"></i>
                                            Rename
                                        </button>

                                        <button
                                            type="button"
                                            class="approve-admin-content-action"
                                        >
                                            <i data-lucide="circle-check"></i>
                                            Approve
                                        </button>

                                        <button
                                            type="button"
                                            class="reject-admin-content-action"
                                        >
                                            <i data-lucide="circle-x"></i>
                                            Reject
                                        </button>

                                        <button
                                            type="button"
                                            class="duplicate-admin-content-action"
                                        >
                                            <i data-lucide="copy"></i>
                                            Duplicate
                                        </button>

                                        <button
                                            type="button"
                                            class="download-admin-content-action"
                                        >
                                            <i data-lucide="download"></i>
                                            Download
                                        </button>

                                        <button
                                            type="button"
                                            class="delete-admin-content-action danger"
                                        >
                                            <i data-lucide="trash-2"></i>
                                            Delete
                                        </button>

                                    </div>

                                </div>

                            </td>

                        </tr>

                        <!-- Content 2 -->
                        <tr
                            data-content-title="Calculus Week 8"
                            data-content-course="Calculus"
                            data-content-uploader="Nafis Karim"
                            data-content-type="docx"
                            data-content-status="processing"
                            data-content-size="1.8 MB"
                            data-content-description="Integration techniques, definite integrals, and application exercises."
                        >

                            <td>

                                <div class="admin-content-item">

                                    <span class="admin-content-file docx">
                                        DOCX
                                    </span>

                                    <div>
                                        <strong>
                                            Calculus Week 8
                                        </strong>

                                        <small>
                                            1.8 MB
                                        </small>
                                    </div>

                                </div>

                            </td>

                            <td>
                                Calculus
                            </td>

                            <td>
                                Nafis Karim
                            </td>

                            <td>
                                <span class="admin-content-type docx">
                                    DOCX
                                </span>
                            </td>

                            <td>
                                <span class="admin-content-status processing">
                                    Processing
                                </span>
                            </td>

                            <td>
                                Yesterday
                            </td>

                            <td>

                                <div class="crud-action-wrap">

                                    <button
                                        type="button"
                                        class="crud-action-trigger"
                                        aria-label="Content actions"
                                    >
                                        <i data-lucide="ellipsis"></i>
                                    </button>

                                    <div class="crud-action-menu">

                                        <button
                                            type="button"
                                            class="view-admin-content-action"
                                        >
                                            <i data-lucide="eye"></i>
                                            View details
                                        </button>

                                        <button
                                            type="button"
                                            class="edit-admin-content-action"
                                        >
                                            <i data-lucide="pencil"></i>
                                            Edit details
                                        </button>

                                        <button
                                            type="button"
                                            class="rename-admin-content-action"
                                        >
                                            <i data-lucide="type"></i>
                                            Rename
                                        </button>

                                        <button
                                            type="button"
                                            class="approve-admin-content-action"
                                        >
                                            <i data-lucide="circle-check"></i>
                                            Approve
                                        </button>

                                        <button
                                            type="button"
                                            class="reject-admin-content-action"
                                        >
                                            <i data-lucide="circle-x"></i>
                                            Reject
                                        </button>

                                        <button
                                            type="button"
                                            class="duplicate-admin-content-action"
                                        >
                                            <i data-lucide="copy"></i>
                                            Duplicate
                                        </button>

                                        <button
                                            type="button"
                                            class="download-admin-content-action"
                                        >
                                            <i data-lucide="download"></i>
                                            Download
                                        </button>

                                        <button
                                            type="button"
                                            class="delete-admin-content-action danger"
                                        >
                                            <i data-lucide="trash-2"></i>
                                            Delete
                                        </button>

                                    </div>

                                </div>

                            </td>

                        </tr>

                        <!-- Content 3 -->
                        <tr
                            data-content-title="Network Security Slides"
                            data-content-course="Computer Networks"
                            data-content-uploader="Mehedi Hasan"
                            data-content-type="slides"
                            data-content-status="rejected"
                            data-content-size="5.6 MB"
                            data-content-description="Slides covering encryption, authentication, network threats, and security controls."
                        >

                            <td>

                                <div class="admin-content-item">

                                    <span class="admin-content-file slides">
                                        PPT
                                    </span>

                                    <div>
                                        <strong>
                                            Network Security Slides
                                        </strong>

                                        <small>
                                            5.6 MB
                                        </small>
                                    </div>

                                </div>

                            </td>

                            <td>
                                Computer Networks
                            </td>

                            <td>
                                Mehedi Hasan
                            </td>

                            <td>
                                <span class="admin-content-type slides">
                                    Slides
                                </span>
                            </td>

                            <td>
                                <span class="admin-content-status rejected">
                                    Rejected
                                </span>
                            </td>

                            <td>
                                2 days ago
                            </td>

                            <td>

                                <div class="crud-action-wrap">

                                    <button
                                        type="button"
                                        class="crud-action-trigger"
                                        aria-label="Content actions"
                                    >
                                        <i data-lucide="ellipsis"></i>
                                    </button>

                                    <div class="crud-action-menu">

                                        <button
                                            type="button"
                                            class="view-admin-content-action"
                                        >
                                            <i data-lucide="eye"></i>
                                            View details
                                        </button>

                                        <button
                                            type="button"
                                            class="edit-admin-content-action"
                                        >
                                            <i data-lucide="pencil"></i>
                                            Edit details
                                        </button>

                                        <button
                                            type="button"
                                            class="rename-admin-content-action"
                                        >
                                            <i data-lucide="type"></i>
                                            Rename
                                        </button>

                                        <button
                                            type="button"
                                            class="approve-admin-content-action"
                                        >
                                            <i data-lucide="circle-check"></i>
                                            Approve
                                        </button>

                                        <button
                                            type="button"
                                            class="reject-admin-content-action"
                                        >
                                            <i data-lucide="circle-x"></i>
                                            Reject
                                        </button>

                                        <button
                                            type="button"
                                            class="duplicate-admin-content-action"
                                        >
                                            <i data-lucide="copy"></i>
                                            Duplicate
                                        </button>

                                        <button
                                            type="button"
                                            class="download-admin-content-action"
                                        >
                                            <i data-lucide="download"></i>
                                            Download
                                        </button>

                                        <button
                                            type="button"
                                            class="delete-admin-content-action danger"
                                        >
                                            <i data-lucide="trash-2"></i>
                                            Delete
                                        </button>

                                    </div>

                                </div>

                            </td>

                        </tr>

                        <!-- Content 4 -->
                        <tr
                            data-content-title="Design Patterns Reference"
                            data-content-course="Software Engineering"
                            data-content-uploader="Raisa Zahin"
                            data-content-type="pdf"
                            data-content-status="approved"
                            data-content-size="4.1 MB"
                            data-content-description="Reference material for creational, structural, and behavioural design patterns."
                        >

                            <td>

                                <div class="admin-content-item">

                                    <span class="admin-content-file pdf">
                                        PDF
                                    </span>

                                    <div>
                                        <strong>
                                            Design Patterns Reference
                                        </strong>

                                        <small>
                                            4.1 MB
                                        </small>
                                    </div>

                                </div>

                            </td>

                            <td>
                                Software Engineering
                            </td>

                            <td>
                                Raisa Zahin
                            </td>

                            <td>
                                <span class="admin-content-type pdf">
                                    PDF
                                </span>
                            </td>

                            <td>
                                <span class="admin-content-status approved">
                                    Approved
                                </span>
                            </td>

                            <td>
                                3 days ago
                            </td>

                            <td>

                                <div class="crud-action-wrap">

                                    <button
                                        type="button"
                                        class="crud-action-trigger"
                                        aria-label="Content actions"
                                    >
                                        <i data-lucide="ellipsis"></i>
                                    </button>

                                    <div class="crud-action-menu">

                                        <button
                                            type="button"
                                            class="view-admin-content-action"
                                        >
                                            <i data-lucide="eye"></i>
                                            View details
                                        </button>

                                        <button
                                            type="button"
                                            class="edit-admin-content-action"
                                        >
                                            <i data-lucide="pencil"></i>
                                            Edit details
                                        </button>

                                        <button
                                            type="button"
                                            class="rename-admin-content-action"
                                        >
                                            <i data-lucide="type"></i>
                                            Rename
                                        </button>

                                        <button
                                            type="button"
                                            class="approve-admin-content-action"
                                        >
                                            <i data-lucide="circle-check"></i>
                                            Approve
                                        </button>

                                        <button
                                            type="button"
                                            class="reject-admin-content-action"
                                        >
                                            <i data-lucide="circle-x"></i>
                                            Reject
                                        </button>

                                        <button
                                            type="button"
                                            class="duplicate-admin-content-action"
                                        >
                                            <i data-lucide="copy"></i>
                                            Duplicate
                                        </button>

                                        <button
                                            type="button"
                                            class="download-admin-content-action"
                                        >
                                            <i data-lucide="download"></i>
                                            Download
                                        </button>

                                        <button
                                            type="button"
                                            class="delete-admin-content-action danger"
                                        >
                                            <i data-lucide="trash-2"></i>
                                            Delete
                                        </button>

                                    </div>

                                </div>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

            <!-- Empty state -->
            <div
                class="admin-content-empty-state"
                id="adminContentEmptyState"
                hidden
            >
                <i data-lucide="file-x-2"></i>

                <strong>
                    No content found
                </strong>

                <p>
                    Try changing the search or filter options.
                </p>
            </div>

        </section>

    </main>

</div>

<!-- Add/Edit Content Modal -->
<div
    class="admin-content-modal"
    id="adminContentModal"
>

    <div
        class="admin-content-modal-overlay"
        id="adminContentModalOverlay"
    ></div>

    <div class="admin-content-modal-card">

        <div class="admin-content-modal-header">

            <div>
                <span class="admin-label">
                    Content management
                </span>

                <h2 id="adminContentModalTitle">
                    Add new content
                </h2>

                <p id="adminContentModalDescription">
                    Create a frontend content record.
                </p>
            </div>

            <button
                type="button"
                class="admin-modal-close"
                id="closeAdminContentModal"
                aria-label="Close content modal"
            >
                <i data-lucide="x"></i>
            </button>

        </div>

        <form id="adminContentForm">

            <div class="admin-content-form-grid">

                <div class="admin-content-form-group">

                    <label for="adminContentTitle">
                        Document title
                    </label>

                    <input
                        type="text"
                        id="adminContentTitle"
                        placeholder="Example: Testing Strategy Notes"
                        required
                    >

                </div>

                <div class="admin-content-form-group">

                    <label for="adminContentCourse">
                        Course
                    </label>

                    <select
                        id="adminContentCourse"
                        required
                    >
                        <option value="">
                            Select course
                        </option>

                        <option value="Software Engineering">
                            Software Engineering
                        </option>

                        <option value="Calculus">
                            Calculus
                        </option>

                        <option value="Computer Networks">
                            Computer Networks
                        </option>
                    </select>

                </div>

            </div>

            <div class="admin-content-form-grid">

                <div class="admin-content-form-group">

                    <label for="adminContentUploader">
                        Uploader
                    </label>

                    <input
                        type="text"
                        id="adminContentUploader"
                        placeholder="Example: Ayesha Rahman"
                        required
                    >

                </div>

                <div class="admin-content-form-group">

                    <label for="adminContentType">
                        File type
                    </label>

                    <select
                        id="adminContentType"
                        required
                    >
                        <option value="pdf">
                            PDF
                        </option>

                        <option value="docx">
                            DOCX
                        </option>

                        <option value="slides">
                            Slides
                        </option>
                    </select>

                </div>

            </div>

            <div class="admin-content-form-grid">

                <div class="admin-content-form-group">

                    <label for="adminContentStatus">
                        Status
                    </label>

                    <select
                        id="adminContentStatus"
                        required
                    >
                        <option value="approved">
                            Approved
                        </option>

                        <option value="processing">
                            Processing
                        </option>

                        <option value="rejected">
                            Rejected
                        </option>
                    </select>

                </div>

                <div class="admin-content-form-group">

                    <label for="adminContentSize">
                        File size
                    </label>

                    <input
                        type="text"
                        id="adminContentSize"
                        placeholder="Example: 3.2 MB"
                        required
                    >

                </div>

            </div>

            <div class="admin-content-form-group">

                <label for="adminContentDescription">
                    Description
                </label>

                <textarea
                    id="adminContentDescription"
                    rows="5"
                    placeholder="Write a short content description..."
                    required
                ></textarea>

            </div>

            <div class="admin-content-modal-actions">

                <button
                    type="button"
                    class="admin-content-cancel-button"
                    id="cancelAdminContentModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="admin-content-save-button"
                >
                    <i data-lucide="save"></i>

                    <span id="adminContentSubmitText">
                        Save content
                    </span>
                </button>

            </div>

        </form>

    </div>

</div>

<?php include("../components/confirm-modal.php"); ?>
<?php include("../components/toast.php"); ?>

<script src="../assets/js/crud.js?v=13"></script>
<script src="../assets/js/admin-content.js?v=1"></script>

<script>
    lucide.createIcons();
</script>

</body>
</html>