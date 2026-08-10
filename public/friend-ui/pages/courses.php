<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Courses | StudyMate</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <link rel="stylesheet" href="../assets/css/courses.css">

    <link rel="stylesheet" href="../assets/css/crud.css">

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<div class="dashboard">

    <?php include("../components/dashboard-sidebar.php"); ?>

    <main class="main">

        <?php include("../components/dashboard-topbar.php"); ?>

        <!-- Page heading -->
        <section class="courses-header">

            <div>
                <span class="page-label">
                    Academic workspace
                </span>

                <h1>Your courses</h1>

                <p>
                    Organize subjects, documents, quizzes, flashcards,
                    and study progress in one place.
                </p>
            </div>

            <button
                type="button"
                class="create-course-button"
                id="openCourseModal"
            >
                <i data-lucide="plus"></i>
                Create course
            </button>

        </section>

        <!-- Search and semester filter -->
        <section class="course-toolbar">

            <div class="course-search">

                <i data-lucide="search"></i>

                <input
                    type="search"
                    id="courseSearch"
                    placeholder="Search courses..."
                >

            </div>

            <select id="semesterFilter">
                <option value="all">All semesters</option>
                <option value="Summer 2026">Summer 2026</option>
                <option value="Spring 2026">Spring 2026</option>
                <option value="Fall 2026">Fall 2026</option>
            </select>

        </section>

        <!-- Course cards -->
        <section
            class="course-grid"
            id="courseGrid"
        >

            <!-- Create course card -->
            <button
                type="button"
                class="new-course-card"
                id="openCourseModalCard"
            >

                <span>
                    <i data-lucide="plus"></i>
                </span>

                <strong>Create a new course</strong>

                <small>
                    Add another subject to your workspace.
                </small>

            </button>

        </section>

    </main>

</div>

<!-- Create/Edit Course Modal -->
<div
    class="course-modal"
    id="courseModal"
>

    <div
        class="course-modal-overlay"
        id="courseModalOverlay"
    ></div>

    <div class="course-modal-card">

        <div class="course-modal-header">

            <div>
                <span class="page-label">
                    Course management
                </span>

                <h2 id="courseModalTitle">
                    Create a course
                </h2>

                <p id="courseModalDescription">
                    Add a new course to your academic workspace.
                </p>
            </div>

            <button
                type="button"
                class="course-modal-close"
                id="closeCourseModal"
                aria-label="Close course modal"
            >
                <i data-lucide="x"></i>
            </button>

        </div>

        <form id="courseForm">

            <div class="course-form-group">

                <label for="courseCode">
                    Course code
                </label>

                <input
                    type="text"
                    id="courseCode"
                    name="course_code"
                    placeholder="Example: CSE311"
                    required
                >

            </div>

            <div class="course-form-group">

                <label for="courseName">
                    Course name
                </label>

                <input
                    type="text"
                    id="courseName"
                    name="course_name"
                    placeholder="Example: Database Systems"
                    required
                >

            </div>

            <div class="course-form-group">

                <label for="courseSemester">
                    Semester
                </label>

                <select
                    id="courseSemester"
                    name="semester"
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

                    <option value="Fall 2026">
                        Fall 2026
                    </option>
                </select>

            </div>

            <div class="course-form-group">

                <label for="courseDescription">
                    Description
                </label>

                <textarea
                    id="courseDescription"
                    name="description"
                    rows="4"
                    placeholder="Write a short course description"
                ></textarea>

            </div>

            <div class="course-modal-actions">

                <button
                    type="button"
                    class="course-cancel-button"
                    id="cancelCourseModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="course-save-button"
                >
                    <i data-lucide="save"></i>
                    <span id="courseSaveButtonText">
                        Save course
                    </span>
                </button>

            </div>

        </form>

    </div>

</div>

<!-- Shared CRUD components -->
<?php include("../components/confirm-modal.php"); ?>
<?php include("../components/toast.php"); ?>

<!-- Shared CRUD behavior -->
<script src="../assets/js/crud.js"></script>

<!-- Courses CRUD behavior -->
<script src="../assets/js/courses.js"></script>

<script>
    lucide.createIcons();
</script>

</body>
</html>