<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Progress | StudyMate</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/progress.css">

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<div class="dashboard">

    <?php include("../components/dashboard-sidebar.php"); ?>

    <main class="main">

        <?php include("../components/dashboard-topbar.php"); ?>

        <section class="progress-header">

            <div>
                <span class="page-label">Learning analytics</span>

                <h1>Your progress</h1>

                <p>
                    Track study time, quiz performance, revision activity,
                    and overall learning consistency.
                </p>
            </div>

            <select class="progress-period">
                <option>This week</option>
                <option>This month</option>
                <option>This semester</option>
            </select>

        </section>

        <section class="progress-overview">

            <article class="progress-stat-card">
                <span class="progress-stat-icon teal">
                    <i data-lucide="clock-3"></i>
                </span>

                <div>
                    <small>Total study time</small>
                    <strong>18.5 hours</strong>
                    <span>+12% from last week</span>
                </div>
            </article>

            <article class="progress-stat-card">
                <span class="progress-stat-icon coral">
                    <i data-lucide="trophy"></i>
                </span>

                <div>
                    <small>Average quiz score</small>
                    <strong>87%</strong>
                    <span>+5% improvement</span>
                </div>
            </article>

            <article class="progress-stat-card">
                <span class="progress-stat-icon blue">
                    <i data-lucide="flame"></i>
                </span>

                <div>
                    <small>Study streak</small>
                    <strong>12 days</strong>
                    <span>Best streak: 18 days</span>
                </div>
            </article>

            <article class="progress-stat-card">
                <span class="progress-stat-icon violet">
                    <i data-lucide="target"></i>
                </span>

                <div>
                    <small>Weekly goal</small>
                    <strong>72%</strong>
                    <span>5 of 7 goals complete</span>
                </div>
            </article>

        </section>

        <section class="progress-grid">

            <article class="analytics-card study-chart-card">

                <div class="analytics-card-header">
                    <div>
                        <span class="page-label">Study activity</span>
                        <h2>Weekly study time</h2>
                    </div>

                    <button type="button">
                        <i data-lucide="more-horizontal"></i>
                    </button>
                </div>

                <div class="bar-chart">

                    <div class="bar-column">
                        <span style="height: 42%"></span>
                        <small>Mon</small>
                    </div>

                    <div class="bar-column">
                        <span style="height: 66%"></span>
                        <small>Tue</small>
                    </div>

                    <div class="bar-column">
                        <span style="height: 55%"></span>
                        <small>Wed</small>
                    </div>

                    <div class="bar-column">
                        <span style="height: 82%"></span>
                        <small>Thu</small>
                    </div>

                    <div class="bar-column">
                        <span style="height: 74%"></span>
                        <small>Fri</small>
                    </div>

                    <div class="bar-column">
                        <span style="height: 91%"></span>
                        <small>Sat</small>
                    </div>

                    <div class="bar-column">
                        <span style="height: 58%"></span>
                        <small>Sun</small>
                    </div>

                </div>

            </article>

            <article class="analytics-card activity-card">

                <div class="analytics-card-header">
                    <div>
                        <span class="page-label">Study methods</span>
                        <h2>Activity breakdown</h2>
                    </div>
                </div>

                <div class="activity-ring">
                    <div class="ring-center">
                        <strong>18.5h</strong>
                        <span>Total</span>
                    </div>
                </div>

                <div class="activity-legend">

                    <div>
                        <span class="legend-dot reading"></span>
                        <small>Reading</small>
                        <strong>38%</strong>
                    </div>

                    <div>
                        <span class="legend-dot quiz"></span>
                        <small>Quizzes</small>
                        <strong>24%</strong>
                    </div>

                    <div>
                        <span class="legend-dot chat"></span>
                        <small>AI Tutor</small>
                        <strong>21%</strong>
                    </div>

                    <div>
                        <span class="legend-dot cards"></span>
                        <small>Flashcards</small>
                        <strong>17%</strong>
                    </div>

                </div>

            </article>

            <article class="analytics-card performance-card">

                <div class="analytics-card-header">
                    <div>
                        <span class="page-label">Quiz analytics</span>
                        <h2>Performance by course</h2>
                    </div>
                </div>

                <div class="performance-list">

                    <div class="performance-item">
                        <div>
                            <strong>Database Systems</strong>
                            <span>92%</span>
                        </div>

                        <div class="performance-track">
                            <span style="width: 92%"></span>
                        </div>
                    </div>

                    <div class="performance-item">
                        <div>
                            <strong>Software Engineering</strong>
                            <span>84%</span>
                        </div>

                        <div class="performance-track">
                            <span style="width: 84%"></span>
                        </div>
                    </div>

                    <div class="performance-item">
                        <div>
                            <strong>Calculus</strong>
                            <span>76%</span>
                        </div>

                        <div class="performance-track">
                            <span style="width: 76%"></span>
                        </div>
                    </div>

                </div>

            </article>

            <article class="analytics-card recent-sessions-card">

                <div class="analytics-card-header">
                    <div>
                        <span class="page-label">Recent activity</span>
                        <h2>Study sessions</h2>
                    </div>

                    <button type="button">
                        View all
                    </button>
                </div>

                <div class="session-list">

                    <div class="session-item">
                        <span class="session-icon teal">
                            <i data-lucide="message-square"></i>
                        </span>

                        <div>
                            <strong>AI Tutor session</strong>
                            <small>Database Systems • 42 minutes</small>
                        </div>

                        <span>Today</span>
                    </div>

                    <div class="session-item">
                        <span class="session-icon coral">
                            <i data-lucide="clipboard-check"></i>
                        </span>

                        <div>
                            <strong>Normalization quiz</strong>
                            <small>Score: 90% • 18 minutes</small>
                        </div>

                        <span>Yesterday</span>
                    </div>

                    <div class="session-item">
                        <span class="session-icon violet">
                            <i data-lucide="layers-3"></i>
                        </span>

                        <div>
                            <strong>Flashcard review</strong>
                            <small>24 cards • 25 minutes</small>
                        </div>

                        <span>2 days ago</span>
                    </div>

                </div>

            </article>

        </section>

    </main>

</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>