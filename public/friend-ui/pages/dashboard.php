<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | StudyMate AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
<div class="dashboard">
    <?php include "../components/dashboard-sidebar.php"; ?>
    <div class="sidebar-scrim" data-sidebar-close></div>

    <main class="main">
        <?php include "../components/dashboard-topbar.php"; ?>

        <section class="dashboard-hero" aria-labelledby="dashboard-title">
            <div>
                <span class="eyebrow">Sunday, 2 August</span>
                <h1 id="dashboard-title">Good morning, Raisa.</h1>
                <p>Pick up where you left off and make today’s study time count.</p>
            </div>
            <div class="daily-goal" aria-label="Daily goal: 72 percent complete">
                <strong>72%</strong>
                <span><b>Daily goal</b><small>43 of 60 minutes</small></span>
            </div>
        </section>

        <section class="stats" aria-label="Study overview">
            <?php include "../components/stat-card.php"; ?>
        </section>

        <div class="dashboard-grid primary-grid">
            <?php include "../components/course-card.php"; ?>
            <?php include "../components/quick-actions.php"; ?>
        </div>

        <?php include "../components/ai-widget.php"; ?>

        <div class="dashboard-grid secondary-grid">
            <?php include "../components/recent-documents.php"; ?>
            <?php include "../components/progress-chart.php"; ?>
        </div>

        <?php include "../components/upcoming-tasks.php"; ?>
    </main>
</div>

<div class="toast" role="status" aria-live="polite"></div>
<script src="../assets/js/dashboard.js"></script>
</body>
</html>
