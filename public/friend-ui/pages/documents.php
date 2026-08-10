<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Documents | StudyMate AI</title>

    <link
        rel="stylesheet"
        href="../assets/css/dashboard.css?v=5"
    >

    <link
        rel="stylesheet"
        href="../assets/css/documents.css?v=5"
    >

    <link
        rel="stylesheet"
        href="../assets/css/crud.css?v=5"
    >

    <link
        rel="stylesheet"
        href="../assets/css/course-combo.css?v=8"
    >

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<div class="dashboard">

    <?php include("../components/dashboard-sidebar.php"); ?>

    <main class="main">

        <?php include("../components/dashboard-topbar.php"); ?>

        <section class="documents-header">
            <div>
                <span class="page-label">
                    Study materials
                </span>

                <h1>Documents</h1>

                <p>
                    Upload PDFs and DOCX files, then manage
                    them from one clean workspace.
                </p>
            </div>

            <button
                type="button"
                class="upload-button"
                id="openUploadModal"
            >
                <i data-lucide="upload"></i>
                Upload document
            </button>
        </section>

        <section class="document-toolbar">

            <div class="document-search">
                <i data-lucide="search"></i>

                <input
                    type="search"
                    id="documentSearch"
                    placeholder="Search documents..."
                >
            </div>

            <div
                class="course-combo"
                id="documentCourseFilterCombo"
            >
                <input
                    type="text"
                    class="course-combo-input"
                    id="documentCourseFilterInput"
                    placeholder="All courses"
                    autocomplete="off"
                >

                <button
                    type="button"
                    class="course-combo-toggle"
                    tabindex="-1"
                    aria-label="Toggle course list"
                >
                    <i
                        data-lucide="chevron-down"
                        class="course-combo-caret"
                    ></i>
                </button>

                <input
                    type="hidden"
                    id="documentCourseFilter"
                    value="all"
                >

                <div class="course-combo-list"></div>
            </div>

        </section>

        <section
            class="documents-list"
            id="documentsList"
        >

            <article
                class="document-card"
                data-document-title="Software Architecture Notes"
                data-document-course="Software Engineering"
                data-document-type="PDF"
                data-document-size="3.1 MB"
            >
                <div class="document-type">
                    PDF
                </div>

                <div class="document-info">
                    <h2>
                        Software Architecture Notes
                    </h2>

                    <p>
                        <span class="document-course">
                            Software Engineering
                        </span>

                        &bull; 22 pages &bull; 3.1 MB
                    </p>

                    <div class="document-tags">
                        <span>Processed</span>
                        <span>Quiz available</span>
                    </div>
                </div>

                <div class="document-card-right">

                    <div class="document-actions">
                        <button
                            type="button"
                            class="document-summary-button"
                        >
                            <i data-lucide="sparkles"></i>
                            Summarize
                        </button>

                        <button
                            type="button"
                            class="document-ai-button"
                        >
                            <i data-lucide="message-square"></i>
                            Ask AI
                        </button>
                    </div>

                    <div class="crud-action-wrap">

                        <button
                            type="button"
                            class="crud-action-trigger"
                            aria-label="Document actions"
                        >
                            <i data-lucide="ellipsis"></i>
                        </button>

                        <div class="crud-action-menu">

                            <button
                                type="button"
                                class="edit-document-action"
                            >
                                <i data-lucide="pencil"></i>
                                Edit details
                            </button>

                            <button
                                type="button"
                                class="rename-document-action"
                            >
                                <i data-lucide="type"></i>
                                Rename
                            </button>

                            <button
                                type="button"
                                class="replace-document-action"
                            >
                                <i data-lucide="refresh-cw"></i>
                                Replace file
                            </button>

                            <button
                                type="button"
                                class="download-document-action"
                            >
                                <i data-lucide="download"></i>
                                Download
                            </button>

                            <button
                                type="button"
                                class="duplicate-document-action"
                            >
                                <i data-lucide="copy"></i>
                                Duplicate
                            </button>

                            <button
                                type="button"
                                class="delete-document-action danger"
                            >
                                <i data-lucide="trash-2"></i>
                                Delete
                            </button>

                        </div>
                    </div>

                </div>
            </article>

            <article
                class="document-card"
                data-document-title="Calculus Week 5 Notes"
                data-document-course="Calculus"
                data-document-type="DOCX"
                data-document-size="1.2 MB"
            >
                <div class="document-type">
                    DOCX
                </div>

                <div class="document-info">
                    <h2>
                        Calculus Week 5 Notes
                    </h2>

                    <p>
                        <span class="document-course">
                            Calculus
                        </span>

                        &bull; 10 pages &bull; 1.2 MB
                    </p>

                    <div class="document-tags">
                        <span>Processing</span>
                    </div>
                </div>

                <div class="document-card-right">

                    <div class="document-actions">
                        <button
                            type="button"
                            class="view-document-button"
                        >
                            <i data-lucide="eye"></i>
                            View
                        </button>
                    </div>

                    <div class="crud-action-wrap">

                        <button
                            type="button"
                            class="crud-action-trigger"
                            aria-label="Document actions"
                        >
                            <i data-lucide="ellipsis"></i>
                        </button>

                        <div class="crud-action-menu">

                            <button
                                type="button"
                                class="edit-document-action"
                            >
                                <i data-lucide="pencil"></i>
                                Edit details
                            </button>

                            <button
                                type="button"
                                class="rename-document-action"
                            >
                                <i data-lucide="type"></i>
                                Rename
                            </button>

                            <button
                                type="button"
                                class="replace-document-action"
                            >
                                <i data-lucide="refresh-cw"></i>
                                Replace file
                            </button>

                            <button
                                type="button"
                                class="download-document-action"
                            >
                                <i data-lucide="download"></i>
                                Download
                            </button>

                            <button
                                type="button"
                                class="duplicate-document-action"
                            >
                                <i data-lucide="copy"></i>
                                Duplicate
                            </button>

                            <button
                                type="button"
                                class="delete-document-action danger"
                            >
                                <i data-lucide="trash-2"></i>
                                Delete
                            </button>

                        </div>
                    </div>

                </div>
            </article>

        </section>

    </main>
</div>

<div
    class="upload-modal"
    id="uploadModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="documentModalTitle"
>
    <div
        class="upload-modal-overlay"
        id="closeUploadModalOverlay"
    ></div>

    <div class="upload-modal-card">

        <div class="upload-modal-header">

            <div>
                <span class="page-label">
                    Study material
                </span>

                <h2 id="documentModalTitle">
                    Upload a document
                </h2>

                <p id="documentModalDescription">
                    Add a PDF or DOCX file to your
                    study materials.
                </p>
            </div>

            <button
                type="button"
                class="upload-modal-close"
                id="closeUploadModal"
                aria-label="Close document modal"
            >
                <i data-lucide="x"></i>
            </button>

        </div>

        <form
            class="upload-form"
            id="documentForm"
        >

            <div class="upload-form-group">

                <label for="document_title">
                    Document title
                </label>

                <input
                    type="text"
                    id="document_title"
                    name="document_title"
                    placeholder="Example: Chapter 4 Study Notes"
                    required
                >

            </div>

            <!--
                The visible course field was removed.
                This hidden value keeps existing JavaScript
                and backend code compatible.
            -->
            <input
                type="hidden"
                id="course"
                name="course"
                value="General"
            >

            <label
                class="upload-dropzone"
                for="document_file"
            >

                <span class="upload-dropzone-icon">
                    <i data-lucide="upload-cloud"></i>
                </span>

                <strong id="selectedDocumentName">
                    Drop your file here
                </strong>

                <small id="selectedDocumentDetails">
                    or click to browse PDF and DOCX files
                </small>

                <input
                    type="file"
                    id="document_file"
                    name="document_file"
                    accept=".pdf,.docx"
                >

            </label>

            <div class="upload-modal-actions">

                <button
                    type="button"
                    class="upload-cancel-button"
                    id="cancelUploadModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="upload-submit-button"
                >
                    <i data-lucide="upload"></i>

                    <span id="documentSubmitText">
                        Upload document
                    </span>
                </button>

            </div>

        </form>

    </div>
</div>

<?php include("../components/confirm-modal.php"); ?>
<?php include("../components/toast.php"); ?>

<script src="../assets/js/crud.js?v=5"></script>

<script src="../assets/js/coursename.js?v=1"></script>

<script src="../assets/js/course-combo.js?v=8"></script>

<script src="../assets/js/documents.js?v=6"></script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        if (window.lucide) {
            window.lucide.createIcons();
        }
    });
</script>

</body>
</html>