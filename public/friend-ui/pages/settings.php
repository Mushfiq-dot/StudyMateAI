<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Settings | StudyMate</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/settings.css">

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<div class="dashboard">

    <?php include("../components/dashboard-sidebar.php"); ?>

    <main class="main">

        <?php include("../components/dashboard-topbar.php"); ?>

        <section class="settings-header">

            <div>
                <span class="page-label">Workspace preferences</span>

                <h1>Settings</h1>

                <p>
                    Manage your account, appearance, notifications,
                    privacy, and learning preferences.
                </p>
            </div>

            <button
                type="button"
                class="save-settings-button"
                id="saveSettingsButton"
            >
                <i data-lucide="save"></i>
                Save changes
            </button>

        </section>

        <section class="settings-layout">

            <aside class="settings-navigation">

                <button
                    type="button"
                    class="settings-nav-item active"
                    data-section="account"
                >
                    <i data-lucide="user-round"></i>

                    <span>
                        <strong>Account</strong>
                        <small>Personal information</small>
                    </span>
                </button>

                <button
                    type="button"
                    class="settings-nav-item"
                    data-section="appearance"
                >
                    <i data-lucide="palette"></i>

                    <span>
                        <strong>Appearance</strong>
                        <small>Theme and display</small>
                    </span>
                </button>

                <button
                    type="button"
                    class="settings-nav-item"
                    data-section="notifications"
                >
                    <i data-lucide="bell"></i>

                    <span>
                        <strong>Notifications</strong>
                        <small>Alerts and reminders</small>
                    </span>
                </button>

                <button
                    type="button"
                    class="settings-nav-item"
                    data-section="learning"
                >
                    <i data-lucide="brain"></i>

                    <span>
                        <strong>Learning</strong>
                        <small>Study preferences</small>
                    </span>
                </button>

                <button
                    type="button"
                    class="settings-nav-item"
                    data-section="privacy"
                >
                    <i data-lucide="shield-check"></i>

                    <span>
                        <strong>Privacy</strong>
                        <small>Security and data</small>
                    </span>
                </button>

            </aside>

            <section class="settings-content">

                <article
                    class="settings-section active"
                    id="account"
                >

                    <div class="settings-section-header">
                        <div>
                            <span class="page-label">Account</span>
                            <h2>Personal information</h2>

                            <p>
                                Update your name, email address, and
                                academic information.
                            </p>
                        </div>
                    </div>

                    <div class="settings-form-grid">

                        <div class="settings-form-group">
                            <label for="settingsName">
                                Full name
                            </label>

                            <input
                                type="text"
                                id="settingsName"
                                value="Raisa Zahin"
                            >
                        </div>

                        <div class="settings-form-group">
                            <label for="settingsEmail">
                                Email address
                            </label>

                            <input
                                type="email"
                                id="settingsEmail"
                                value="raisa@example.com"
                            >
                        </div>

                        <div class="settings-form-group">
                            <label for="settingsUniversity">
                                University
                            </label>

                            <input
                                type="text"
                                id="settingsUniversity"
                                value="North South University"
                            >
                        </div>

                        <div class="settings-form-group">
                            <label for="settingsDepartment">
                                Department
                            </label>

                            <input
                                type="text"
                                id="settingsDepartment"
                                value="Computer Science & Engineering"
                            >
                        </div>

                    </div>

                </article>

                <article
                    class="settings-section"
                    id="appearance"
                >

                    <div class="settings-section-header">
                        <div>
                            <span class="page-label">Appearance</span>
                            <h2>Theme and display</h2>

                            <p>
                                Choose how StudyMate looks on your device.
                            </p>
                        </div>
                    </div>

                    <div class="theme-options">

                        <label class="theme-option active">
                            <input
                                type="radio"
                                name="theme"
                                value="light"
                                checked
                            >

                            <span class="theme-preview light-preview">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>

                            <strong>Light</strong>
                            <small>Bright and clean workspace</small>
                        </label>

                        <label class="theme-option">
                            <input
                                type="radio"
                                name="theme"
                                value="dark"
                            >

                            <span class="theme-preview dark-preview">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>

                            <strong>Dark</strong>
                            <small>Reduced brightness for night study</small>
                        </label>

                        <label class="theme-option">
                            <input
                                type="radio"
                                name="theme"
                                value="system"
                            >

                            <span class="theme-preview system-preview">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>

                            <strong>System</strong>
                            <small>Match your device preference</small>
                        </label>

                    </div>

                    <div class="settings-row">

                        <div>
                            <strong>Compact layout</strong>
                            <small>
                                Reduce spacing and show more information.
                            </small>
                        </div>

                        <label class="toggle-control">
                            <input type="checkbox" id="compactLayout">
                            <span></span>
                        </label>

                    </div>

                    <div class="settings-row">

                        <div>
                            <strong>Reduce motion</strong>
                            <small>
                                Limit animations and transitions.
                            </small>
                        </div>

                        <label class="toggle-control">
                            <input type="checkbox" id="reduceMotion">
                            <span></span>
                        </label>

                    </div>

                </article>

                <article
                    class="settings-section"
                    id="notifications"
                >

                    <div class="settings-section-header">
                        <div>
                            <span class="page-label">Notifications</span>
                            <h2>Alerts and reminders</h2>

                            <p>
                                Choose which updates you want to receive.
                            </p>
                        </div>
                    </div>

                    <div class="settings-row">

                        <div>
                            <strong>Study reminders</strong>
                            <small>
                                Receive reminders for scheduled study sessions.
                            </small>
                        </div>

                        <label class="toggle-control">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>

                    </div>

                    <div class="settings-row">

                        <div>
                            <strong>Quiz notifications</strong>
                            <small>
                                Get reminders about pending quizzes.
                            </small>
                        </div>

                        <label class="toggle-control">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>

                    </div>

                    <div class="settings-row">

                        <div>
                            <strong>AI processing updates</strong>
                            <small>
                                Know when summaries, quizzes, or flashcards
                                are ready.
                            </small>
                        </div>

                        <label class="toggle-control">
                            <input type="checkbox" checked>
                            <span></span>
                        </label>

                    </div>

                    <div class="settings-row">

                        <div>
                            <strong>Email updates</strong>
                            <small>
                                Receive weekly progress summaries by email.
                            </small>
                        </div>

                        <label class="toggle-control">
                            <input type="checkbox">
                            <span></span>
                        </label>

                    </div>

                </article>

                <article
                    class="settings-section"
                    id="learning"
                >

                    <div class="settings-section-header">
                        <div>
                            <span class="page-label">Learning</span>
                            <h2>Study preferences</h2>

                            <p>
                                Customise your default learning experience.
                            </p>
                        </div>
                    </div>

                    <div class="settings-form-grid">

                        <div class="settings-form-group">
                            <label for="defaultCourse">
                                Default course
                            </label>

                            <select id="defaultCourse">
                                <option>Database Systems</option>
                                <option>Software Engineering</option>
                                <option>Calculus</option>
                            </select>
                        </div>

                        <div class="settings-form-group">
                            <label for="defaultDifficulty">
                                Quiz difficulty
                            </label>

                            <select id="defaultDifficulty">
                                <option>Easy</option>
                                <option selected>Medium</option>
                                <option>Hard</option>
                            </select>
                        </div>

                        <div class="settings-form-group">
                            <label for="dailyGoal">
                                Daily study goal
                            </label>

                            <select id="dailyGoal">
                                <option>30 minutes</option>
                                <option selected>60 minutes</option>
                                <option>90 minutes</option>
                                <option>120 minutes</option>
                            </select>
                        </div>

                        <div class="settings-form-group">
                            <label for="language">
                                Language
                            </label>

                            <select id="language">
                                <option selected>English</option>
                                <option>Bangla</option>
                            </select>
                        </div>

                    </div>

                </article>

                <article
                    class="settings-section"
                    id="privacy"
                >

                    <div class="settings-section-header">
                        <div>
                            <span class="page-label">Privacy</span>
                            <h2>Security and data</h2>

                            <p>
                                Review account security and data preferences.
                            </p>
                        </div>
                    </div>

                    <div class="security-card">

                        <div>
                            <span class="security-icon">
                                <i data-lucide="key-round"></i>
                            </span>

                            <div>
                                <strong>Change password</strong>
                                <small>
                                    Update your account password.
                                </small>
                            </div>
                        </div>

                        <button type="button">
                            Change password
                        </button>

                    </div>

                    <div class="security-card">

                        <div>
                            <span class="security-icon">
                                <i data-lucide="download"></i>
                            </span>

                            <div>
                                <strong>Download your data</strong>
                                <small>
                                    Export your profile and learning activity.
                                </small>
                            </div>
                        </div>

                        <button type="button">
                            Download
                        </button>

                    </div>

                    <div class="security-card danger">

                        <div>
                            <span class="security-icon">
                                <i data-lucide="trash-2"></i>
                            </span>

                            <div>
                                <strong>Delete account</strong>
                                <small>
                                    Permanently remove your StudyMate account.
                                </small>
                            </div>
                        </div>

                        <button type="button">
                            Delete account
                        </button>

                    </div>

                </article>

            </section>

        </section>

    </main>

</div>

<div
    class="settings-toast"
    id="settingsToast"
>
    <i data-lucide="circle-check"></i>
    <span>Settings saved successfully.</span>
</div>

<script src="../assets/js/settings.js"></script>

<script>
    lucide.createIcons();
</script>

</body>
</html>
