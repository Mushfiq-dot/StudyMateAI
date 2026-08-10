<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Profile | StudyMate</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/profile.css">

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<div class="dashboard">

    <?php include("../components/dashboard-sidebar.php"); ?>

    <main class="main">

        <?php include("../components/dashboard-topbar.php"); ?>

        <section class="profile-header">

            <div>
                <span class="page-label">Personal workspace</span>

                <h1>Your profile</h1>

                <p>
                    Manage your personal information, academic details,
                    achievements, and learning activity.
                </p>
            </div>

            <button
                type="button"
                class="edit-profile-button"
                id="editProfileButton"
            >
                <i data-lucide="pencil"></i>
                Edit profile
            </button>

        </section>

        <section class="profile-layout">

            <aside class="profile-summary-card">

                <div class="profile-cover"></div>

                <div class="profile-avatar-wrap">
                    <div class="profile-main-avatar">
                        R
                    </div>

                    <button
                        type="button"
                        class="change-avatar-button"
                        aria-label="Change profile picture"
                    >
                        <i data-lucide="camera"></i>
                    </button>
                </div>

                <div class="profile-summary-content">

                    <h2>Raisa Zahin</h2>

                    <p>Computer Science Student</p>

                    <span class="profile-email">
                        raisa@example.com
                    </span>

                    <div class="profile-tags">

                        <span>
                            <i data-lucide="graduation-cap"></i>
                            North South University
                        </span>

                        <span>
                            <i data-lucide="book-open"></i>
                            CSE
                        </span>

                        <span>
                            <i data-lucide="calendar-days"></i>
                            Summer 2026
                        </span>

                    </div>

                    <div class="profile-divider"></div>

                    <div class="profile-completion">

                        <div>
                            <span>Profile completion</span>
                            <strong>85%</strong>
                        </div>

                        <div class="profile-completion-track">
                            <span style="width: 85%"></span>
                        </div>

                    </div>

                </div>

            </aside>

            <section class="profile-content">

                <div class="profile-stats">

                    <article>
                        <span class="profile-stat-icon teal">
                            <i data-lucide="files"></i>
                        </span>

                        <div>
                            <small>Documents</small>
                            <strong>24</strong>
                        </div>
                    </article>

                    <article>
                        <span class="profile-stat-icon coral">
                            <i data-lucide="message-square"></i>
                        </span>

                        <div>
                            <small>AI chats</small>
                            <strong>38</strong>
                        </div>
                    </article>

                    <article>
                        <span class="profile-stat-icon blue">
                            <i data-lucide="clipboard-check"></i>
                        </span>

                        <div>
                            <small>Quizzes completed</small>
                            <strong>18</strong>
                        </div>
                    </article>

                    <article>
                        <span class="profile-stat-icon violet">
                            <i data-lucide="layers-3"></i>
                        </span>

                        <div>
                            <small>Flashcards mastered</small>
                            <strong>126</strong>
                        </div>
                    </article>

                </div>

                <div class="profile-grid">

                    <article class="profile-card achievements-card">

                        <div class="profile-card-header">
                            <div>
                                <span class="page-label">Milestones</span>
                                <h2>Achievements</h2>
                            </div>

                            <button type="button">
                                View all
                            </button>
                        </div>

                        <div class="achievement-list">

                            <div class="achievement-item">
                                <span class="achievement-icon gold">
                                    <i data-lucide="flame"></i>
                                </span>

                                <div>
                                    <strong>12-Day Study Streak</strong>
                                    <small>
                                        Studied consistently for twelve days.
                                    </small>
                                </div>
                            </div>

                            <div class="achievement-item">
                                <span class="achievement-icon teal">
                                    <i data-lucide="trophy"></i>
                                </span>

                                <div>
                                    <strong>Quiz Master</strong>
                                    <small>
                                        Scored above 90% in five quizzes.
                                    </small>
                                </div>
                            </div>

                            <div class="achievement-item">
                                <span class="achievement-icon violet">
                                    <i data-lucide="brain"></i>
                                </span>

                                <div>
                                    <strong>Flashcard Focus</strong>
                                    <small>
                                        Reviewed more than 100 flashcards.
                                    </small>
                                </div>
                            </div>

                        </div>

                    </article>

                    <article class="profile-card academic-card">

                        <div class="profile-card-header">
                            <div>
                                <span class="page-label">Academic details</span>
                                <h2>Student information</h2>
                            </div>
                        </div>

                        <div class="academic-list">

                            <div>
                                <span>University</span>
                                <strong>North South University</strong>
                            </div>

                            <div>
                                <span>Department</span>
                                <strong>Computer Science & Engineering</strong>
                            </div>

                            <div>
                                <span>Student ID</span>
                                <strong>2421777642</strong>
                            </div>

                            <div>
                                <span>Current semester</span>
                                <strong>Summer 2026</strong>
                            </div>

                            <div>
                                <span>Account created</span>
                                <strong>July 2026</strong>
                            </div>

                        </div>

                    </article>

                    <article class="profile-card activity-timeline-card">

                        <div class="profile-card-header">
                            <div>
                                <span class="page-label">Recent activity</span>
                                <h2>Learning timeline</h2>
                            </div>
                        </div>

                        <div class="activity-timeline">

                            <div class="timeline-item">
                                <span class="timeline-dot teal"></span>

                                <div>
                                    <strong>Completed a quiz</strong>
                                    <small>
                                        Database Normalization • Score 90%
                                    </small>
                                </div>

                                <span>Today</span>
                            </div>

                            <div class="timeline-item">
                                <span class="timeline-dot coral"></span>

                                <div>
                                    <strong>Uploaded a document</strong>
                                    <small>
                                        Software Architecture Notes.pdf
                                    </small>
                                </div>

                                <span>Yesterday</span>
                            </div>

                            <div class="timeline-item">
                                <span class="timeline-dot violet"></span>

                                <div>
                                    <strong>Reviewed flashcards</strong>
                                    <small>
                                        24 cards from Database Systems
                                    </small>
                                </div>

                                <span>2 days ago</span>
                            </div>

                            <div class="timeline-item">
                                <span class="timeline-dot blue"></span>

                                <div>
                                    <strong>Asked the AI Tutor</strong>
                                    <small>
                                        Discussed Third Normal Form
                                    </small>
                                </div>

                                <span>3 days ago</span>
                            </div>

                        </div>

                    </article>

                </div>

            </section>

        </section>

    </main>

</div>

<div
    class="profile-modal"
    id="profileModal"
>

    <div
        class="profile-modal-overlay"
        id="profileModalOverlay"
    ></div>

    <div class="profile-modal-card">

        <div class="profile-modal-header">

            <div>
                <span class="page-label">Account details</span>
                <h2>Edit your profile</h2>
                <p>
                    Update your personal and academic information.
                </p>
            </div>

            <button
                type="button"
                class="profile-modal-close"
                id="closeProfileModal"
            >
                <i data-lucide="x"></i>
            </button>

        </div>

        <form
            class="profile-form"
            id="profileForm"
        >

            <div class="profile-form-grid">

                <div class="profile-form-group">
                    <label for="profileName">Full name</label>

                    <input
                        type="text"
                        id="profileName"
                        value="Raisa Zahin"
                        required
                    >
                </div>

                <div class="profile-form-group">
                    <label for="profileEmail">Email address</label>

                    <input
                        type="email"
                        id="profileEmail"
                        value="raisa@example.com"
                        required
                    >
                </div>

            </div>

            <div class="profile-form-grid">

                <div class="profile-form-group">
                    <label for="profileUniversity">University</label>

                    <input
                        type="text"
                        id="profileUniversity"
                        value="North South University"
                    >
                </div>

                <div class="profile-form-group">
                    <label for="profileDepartment">Department</label>

                    <input
                        type="text"
                        id="profileDepartment"
                        value="Computer Science & Engineering"
                    >
                </div>

            </div>

            <div class="profile-form-grid">

                <div class="profile-form-group">
                    <label for="profileStudentId">Student ID</label>

                    <input
                        type="text"
                        id="profileStudentId"
                        value="2421777642"
                    >
                </div>

                <div class="profile-form-group">
                    <label for="profileSemester">Semester</label>

                    <input
                        type="text"
                        id="profileSemester"
                        value="Summer 2026"
                    >
                </div>

            </div>

            <div class="profile-modal-actions">

                <button
                    type="button"
                    class="profile-cancel-button"
                    id="cancelProfileModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="profile-save-button"
                >
                    <i data-lucide="save"></i>
                    Save changes
                </button>

            </div>

        </form>

    </div>

</div>

<div
    class="profile-toast"
    id="profileToast"
>
    <i data-lucide="circle-check"></i>
    <span>Profile updated successfully.</span>
</div>

<script src="../assets/js/profile.js"></script>

<script>
    lucide.createIcons();
</script>

</body>
</html>
