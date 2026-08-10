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

    <title>Reports | StudyMate Admin</title>

    <link
        rel="stylesheet"
        href="../assets/css/admin.css?v=14"
    >

    <link
        rel="stylesheet"
        href="../assets/css/admin-reports.css?v=1"
    >

    <link
        rel="stylesheet"
        href="../assets/css/crud.css?v=14"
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
                    Analytics and reporting
                </span>

                <h1>System reports</h1>

                <p>
                    Review user growth, course activity,
                    document uploads, quiz generation,
                    and recent platform events.
                </p>
            </div>

            <div class="admin-header-actions">

                <button
                    type="button"
                    class="admin-outline-button"
                    id="refreshReportsButton"
                >
                    <i data-lucide="refresh-cw"></i>
                    Refresh
                </button>

                <button
                    type="button"
                    class="admin-primary-button"
                    id="exportReportButton"
                >
                    <i data-lucide="download"></i>
                    Export report
                </button>

            </div>

        </header>

        <section class="admin-reports-toolbar">

            <div class="admin-report-filter-group">

                <label for="reportDateRange">
                    Date range
                </label>

                <select id="reportDateRange">
                    <option value="7">
                        Last 7 days
                    </option>

                    <option value="30" selected>
                        Last 30 days
                    </option>

                    <option value="90">
                        Last 90 days
                    </option>

                    <option value="365">
                        Last year
                    </option>
                </select>

            </div>

            <div class="admin-report-filter-group">

                <label for="reportCourseFilter">
                    Course
                </label>

                <select id="reportCourseFilter">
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

            </div>

            <div class="admin-report-filter-group">

                <label for="reportActivityFilter">
                    Activity type
                </label>

                <select id="reportActivityFilter">
                    <option value="all">
                        All activity
                    </option>

                    <option value="users">
                        User activity
                    </option>

                    <option value="courses">
                        Course activity
                    </option>

                    <option value="documents">
                        Document activity
                    </option>

                    <option value="quizzes">
                        Quiz activity
                    </option>
                </select>

            </div>

        </section>

        <section class="admin-report-summary">

            <article class="admin-report-stat-card">

                <span class="admin-stat-icon teal">
                    <i data-lucide="user-plus"></i>
                </span>

                <div>
                    <small>New users</small>

                    <strong id="reportNewUsers">
                        142
                    </strong>

                    <span class="report-change positive">
                        <i data-lucide="trending-up"></i>
                        12.4% increase
                    </span>
                </div>

            </article>

            <article class="admin-report-stat-card">

                <span class="admin-stat-icon blue">
                    <i data-lucide="book-open-check"></i>
                </span>

                <div>
                    <small>Course activity</small>

                    <strong id="reportCourseActivity">
                        684
                    </strong>

                    <span class="report-change positive">
                        <i data-lucide="trending-up"></i>
                        8.2% increase
                    </span>
                </div>

            </article>

            <article class="admin-report-stat-card">

                <span class="admin-stat-icon coral">
                    <i data-lucide="files"></i>
                </span>

                <div>
                    <small>Documents uploaded</small>

                    <strong id="reportDocuments">
                        327
                    </strong>

                    <span class="report-change positive">
                        <i data-lucide="trending-up"></i>
                        15.8% increase
                    </span>
                </div>

            </article>

            <article class="admin-report-stat-card">

                <span class="admin-stat-icon violet">
                    <i data-lucide="clipboard-check"></i>
                </span>

                <div>
                    <small>Quizzes generated</small>

                    <strong id="reportQuizzes">
                        491
                    </strong>

                    <span class="report-change negative">
                        <i data-lucide="trending-down"></i>
                        2.3% decrease
                    </span>
                </div>

            </article>

        </section>

        <section class="admin-reports-grid">

            <article class="admin-panel admin-report-chart-panel">

                <div class="admin-panel-header">

                    <div>
                        <span class="admin-label">
                            Growth
                        </span>

                        <h2>User growth</h2>

                        <p>
                            New registrations during the selected period.
                        </p>
                    </div>

                    <span class="admin-report-period">
                        Last 30 days
                    </span>

                </div>

                <div
                    class="admin-chart"
                    id="userGrowthChart"
                    aria-label="User growth chart"
                >

                    <div
                        class="admin-chart-bar"
                        style="--bar-height: 36%;"
                    >
                        <span>Mon</span>
                    </div>

                    <div
                        class="admin-chart-bar"
                        style="--bar-height: 52%;"
                    >
                        <span>Tue</span>
                    </div>

                    <div
                        class="admin-chart-bar"
                        style="--bar-height: 44%;"
                    >
                        <span>Wed</span>
                    </div>

                    <div
                        class="admin-chart-bar"
                        style="--bar-height: 68%;"
                    >
                        <span>Thu</span>
                    </div>

                    <div
                        class="admin-chart-bar"
                        style="--bar-height: 62%;"
                    >
                        <span>Fri</span>
                    </div>

                    <div
                        class="admin-chart-bar"
                        style="--bar-height: 83%;"
                    >
                        <span>Sat</span>
                    </div>

                    <div
                        class="admin-chart-bar"
                        style="--bar-height: 74%;"
                    >
                        <span>Sun</span>
                    </div>

                </div>

            </article>

            <article class="admin-panel admin-report-breakdown-panel">

                <div class="admin-panel-header">

                    <div>
                        <span class="admin-label">
                            Distribution
                        </span>

                        <h2>Content status</h2>

                        <p>
                            Current document moderation breakdown.
                        </p>
                    </div>

                </div>

                <div class="admin-report-breakdown">

                    <div class="admin-breakdown-item">

                        <div class="admin-breakdown-copy">
                            <span>
                                Approved
                            </span>

                            <strong>
                                68%
                            </strong>
                        </div>

                        <div class="admin-breakdown-track">
                            <div
                                class="approved"
                                style="width: 68%;"
                            ></div>
                        </div>

                    </div>

                    <div class="admin-breakdown-item">

                        <div class="admin-breakdown-copy">
                            <span>
                                Processing
                            </span>

                            <strong>
                                21%
                            </strong>
                        </div>

                        <div class="admin-breakdown-track">
                            <div
                                class="processing"
                                style="width: 21%;"
                            ></div>
                        </div>

                    </div>

                    <div class="admin-breakdown-item">

                        <div class="admin-breakdown-copy">
                            <span>
                                Rejected
                            </span>

                            <strong>
                                11%
                            </strong>
                        </div>

                        <div class="admin-breakdown-track">
                            <div
                                class="rejected"
                                style="width: 11%;"
                            ></div>
                        </div>

                    </div>

                </div>

            </article>

        </section>

        <section class="admin-reports-secondary-grid">

            <article class="admin-panel">

                <div class="admin-panel-header">

                    <div>
                        <span class="admin-label">
                            Course performance
                        </span>

                        <h2>Most active courses</h2>
                    </div>

                    <span
                        class="admin-report-result-count"
                        id="reportCourseCount"
                    >
                        3 courses
                    </span>

                </div>

                <div class="admin-report-course-list">

                    <article
                        class="admin-report-course-item"
                        data-report-course="Software Engineering"
                    >

                        <span class="admin-course-code teal">
                            CSE327
                        </span>

                        <div>
                            <strong>
                                Software Engineering
                            </strong>

                            <small>
                                124 students · 18 documents
                            </small>
                        </div>

                        <span class="admin-report-score">
                            92%
                        </span>

                    </article>

                    <article
                        class="admin-report-course-item"
                        data-report-course="Calculus"
                    >

                        <span class="admin-course-code violet">
                            MAT120
                        </span>

                        <div>
                            <strong>
                                Calculus
                            </strong>

                            <small>
                                98 students · 22 documents
                            </small>
                        </div>

                        <span class="admin-report-score">
                            84%
                        </span>

                    </article>

                    <article
                        class="admin-report-course-item"
                        data-report-course="Computer Networks"
                    >

                        <span class="admin-course-code blue">
                            CSE421
                        </span>

                        <div>
                            <strong>
                                Computer Networks
                            </strong>

                            <small>
                                76 students · 11 documents
                            </small>
                        </div>

                        <span class="admin-report-score">
                            78%
                        </span>

                    </article>

                </div>

            </article>

            <article class="admin-panel">

                <div class="admin-panel-header">

                    <div>
                        <span class="admin-label">
                            Platform activity
                        </span>

                        <h2>Recent system events</h2>
                    </div>

                </div>

                <div
                    class="admin-report-activity-list"
                    id="reportActivityList"
                >

                    <article
                        class="admin-report-activity"
                        data-report-type="users"
                        data-report-course="all"
                    >

                        <span class="admin-activity-icon teal">
                            <i data-lucide="user-plus"></i>
                        </span>

                        <div>
                            <strong>
                                New user registered
                            </strong>

                            <p>
                                Ayesha Rahman created a student account.
                            </p>

                            <small>
                                8 minutes ago
                            </small>
                        </div>

                    </article>

                    <article
                        class="admin-report-activity"
                        data-report-type="documents"
                        data-report-course="Software Engineering"
                    >

                        <span class="admin-activity-icon blue">
                            <i data-lucide="file-up"></i>
                        </span>

                        <div>
                            <strong>
                                Document approved
                            </strong>

                            <p>
                                Software Testing Notes was approved.
                            </p>

                            <small>
                                24 minutes ago
                            </small>
                        </div>

                    </article>

                    <article
                        class="admin-report-activity"
                        data-report-type="quizzes"
                        data-report-course="Calculus"
                    >

                        <span class="admin-activity-icon violet">
                            <i data-lucide="clipboard-check"></i>
                        </span>

                        <div>
                            <strong>
                                Quiz generated
                            </strong>

                            <p>
                                Integration Techniques Challenge was created.
                            </p>

                            <small>
                                1 hour ago
                            </small>
                        </div>

                    </article>

                    <article
                        class="admin-report-activity"
                        data-report-type="courses"
                        data-report-course="Computer Networks"
                    >

                        <span class="admin-activity-icon coral">
                            <i data-lucide="book-plus"></i>
                        </span>

                        <div>
                            <strong>
                                Course updated
                            </strong>

                            <p>
                                Computer Networks was moved to draft.
                            </p>

                            <small>
                                3 hours ago
                            </small>
                        </div>

                    </article>

                </div>

                <div
                    class="admin-report-empty-state"
                    id="reportActivityEmptyState"
                    hidden
                >
                    <i data-lucide="activity"></i>

                    <strong>
                        No activity found
                    </strong>

                    <p>
                        Change the course or activity filters.
                    </p>
                </div>

            </article>

        </section>

    </main>

</div>

<?php include("../components/confirm-modal.php"); ?>
<?php include("../components/toast.php"); ?>

<script src="../assets/js/crud.js?v=14"></script>
<script src="../assets/js/admin-reports.js?v=1"></script>

<script>
    lucide.createIcons();
</script>

</body>
</html>