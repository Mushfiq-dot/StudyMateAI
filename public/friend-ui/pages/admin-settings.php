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

    <title>Admin Settings | StudyMate</title>

    <link
        rel="stylesheet"
        href="../assets/css/admin.css?v=15"
    >

    <link
        rel="stylesheet"
        href="../assets/css/admin-settings.css?v=1"
    >

    <link
        rel="stylesheet"
        href="../assets/css/crud.css?v=15"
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
                    System configuration
                </span>

                <h1>Admin settings</h1>

                <p>
                    Manage administrator information, platform preferences,
                    registration access, uploads, and AI features.
                </p>
            </div>

            <div class="admin-header-actions">

                <button
                    type="button"
                    class="admin-outline-button"
                    id="resetAdminSettings"
                >
                    <i data-lucide="rotate-ccw"></i>
                    Reset settings
                </button>

                <button
                    type="submit"
                    class="admin-primary-button"
                    form="adminSettingsForm"
                >
                    <i data-lucide="save"></i>
                    Save settings
                </button>

            </div>

        </header>

        <form
            class="admin-settings-form"
            id="adminSettingsForm"
        >

            <section class="admin-settings-grid">

                <div class="admin-settings-main">

                    <!-- Admin profile -->
                    <article class="admin-panel admin-settings-section">

                        <div class="admin-panel-header">

                            <div>
                                <span class="admin-label">
                                    Administrator
                                </span>

                                <h2>Admin profile</h2>

                                <p>
                                    Update the information shown inside
                                    the administration console.
                                </p>
                            </div>

                            <span class="admin-settings-icon">
                                <i data-lucide="shield-user"></i>
                            </span>

                        </div>

                        <div class="admin-settings-profile">

                            <div class="admin-settings-avatar">
                                RZ
                            </div>

                            <div class="admin-settings-profile-copy">

                                <strong>
                                    Administrator account
                                </strong>

                                <span>
                                    This information is currently stored
                                    only in the frontend settings demo.
                                </span>

                            </div>

                        </div>

                        <div class="admin-settings-form-grid">

                            <div class="admin-settings-field">

                                <label for="adminFullName">
                                    Full name
                                </label>

                                <input
                                    type="text"
                                    id="adminFullName"
                                    name="adminFullName"
                                    value="Raisa Zahin"
                                    required
                                >

                            </div>

                            <div class="admin-settings-field">

                                <label for="adminEmail">
                                    Admin email
                                </label>

                                <input
                                    type="email"
                                    id="adminEmail"
                                    name="adminEmail"
                                    value="raisazahin1708@gmail.com"
                                    required
                                >

                            </div>

                        </div>

                        <div class="admin-settings-form-grid">

                            <div class="admin-settings-field">

                                <label for="adminDisplayRole">
                                    Display role
                                </label>

                                <input
                                    type="text"
                                    id="adminDisplayRole"
                                    name="adminDisplayRole"
                                    value="Super Administrator"
                                    required
                                >

                            </div>

                            <div class="admin-settings-field">

                                <label for="adminTimezone">
                                    Time zone
                                </label>

                                <select
                                    id="adminTimezone"
                                    name="adminTimezone"
                                    required
                                >
                                    <option value="Asia/Dhaka" selected>
                                        Asia/Dhaka
                                    </option>

                                    <option value="UTC">
                                        UTC
                                    </option>

                                    <option value="Asia/Kolkata">
                                        Asia/Kolkata
                                    </option>

                                    <option value="Europe/London">
                                        Europe/London
                                    </option>

                                    <option value="America/New_York">
                                        America/New_York
                                    </option>
                                </select>

                            </div>

                        </div>

                    </article>

                    <!-- Platform settings -->
                    <article class="admin-panel admin-settings-section">

                        <div class="admin-panel-header">

                            <div>
                                <span class="admin-label">
                                    Platform
                                </span>

                                <h2>General settings</h2>

                                <p>
                                    Configure the main StudyMate platform
                                    information and default account behavior.
                                </p>
                            </div>

                            <span class="admin-settings-icon">
                                <i data-lucide="sliders-horizontal"></i>
                            </span>

                        </div>

                        <div class="admin-settings-form-grid">

                            <div class="admin-settings-field">

                                <label for="siteName">
                                    Site name
                                </label>

                                <input
                                    type="text"
                                    id="siteName"
                                    name="siteName"
                                    value="StudyMate"
                                    required
                                >

                            </div>

                            <div class="admin-settings-field">

                                <label for="supportEmail">
                                    Support email
                                </label>

                                <input
                                    type="email"
                                    id="supportEmail"
                                    name="supportEmail"
                                    value="support@studymate.local"
                                    required
                                >

                            </div>

                        </div>

                        <div class="admin-settings-form-grid">

                            <div class="admin-settings-field">

                                <label for="defaultUserRole">
                                    Default user role
                                </label>

                                <select
                                    id="defaultUserRole"
                                    name="defaultUserRole"
                                    required
                                >
                                    <option value="student" selected>
                                        Student
                                    </option>

                                    <option value="moderator">
                                        Moderator
                                    </option>

                                    <option value="admin">
                                        Administrator
                                    </option>
                                </select>

                            </div>

                            <div class="admin-settings-field">

                                <label for="defaultAccountStatus">
                                    Default account status
                                </label>

                                <select
                                    id="defaultAccountStatus"
                                    name="defaultAccountStatus"
                                    required
                                >
                                    <option value="active">
                                        Active
                                    </option>

                                    <option value="pending" selected>
                                        Pending approval
                                    </option>

                                    <option value="suspended">
                                        Suspended
                                    </option>
                                </select>

                            </div>

                        </div>

                        <div class="admin-settings-field">

                            <label for="siteDescription">
                                Site description
                            </label>

                            <textarea
                                id="siteDescription"
                                name="siteDescription"
                                rows="4"
                            >AI-powered academic workspace for courses, documents, flashcards, quizzes, and guided study support.</textarea>

                        </div>

                    </article>

                    <!-- Upload settings -->
                    <article class="admin-panel admin-settings-section">

                        <div class="admin-panel-header">

                            <div>
                                <span class="admin-label">
                                    Documents
                                </span>

                                <h2>Upload settings</h2>

                                <p>
                                    Control file size limits and the document
                                    formats accepted by the platform.
                                </p>
                            </div>

                            <span class="admin-settings-icon">
                                <i data-lucide="file-cog"></i>
                            </span>

                        </div>

                        <div class="admin-settings-form-grid">

                            <div class="admin-settings-field">

                                <label for="maximumUploadSize">
                                    Maximum upload size
                                </label>

                                <div class="admin-input-suffix">

                                    <input
                                        type="number"
                                        id="maximumUploadSize"
                                        name="maximumUploadSize"
                                        min="1"
                                        max="100"
                                        value="20"
                                        required
                                    >

                                    <span>MB</span>

                                </div>

                            </div>

                            <div class="admin-settings-field">

                                <label for="processingTimeout">
                                    Processing timeout
                                </label>

                                <div class="admin-input-suffix">

                                    <input
                                        type="number"
                                        id="processingTimeout"
                                        name="processingTimeout"
                                        min="1"
                                        max="120"
                                        value="15"
                                        required
                                    >

                                    <span>minutes</span>

                                </div>

                            </div>

                        </div>

                        <fieldset class="admin-settings-options">

                            <legend>
                                Allowed file types
                            </legend>

                            <label class="admin-check-option">

                                <input
                                    type="checkbox"
                                    name="allowedFileTypes[]"
                                    value="pdf"
                                    checked
                                >

                                <span>
                                    <strong>PDF documents</strong>
                                    <small>.pdf files</small>
                                </span>

                            </label>

                            <label class="admin-check-option">

                                <input
                                    type="checkbox"
                                    name="allowedFileTypes[]"
                                    value="docx"
                                    checked
                                >

                                <span>
                                    <strong>Word documents</strong>
                                    <small>.docx files</small>
                                </span>

                            </label>

                            <label class="admin-check-option">

                                <input
                                    type="checkbox"
                                    name="allowedFileTypes[]"
                                    value="slides"
                                    checked
                                >

                                <span>
                                    <strong>Presentation slides</strong>
                                    <small>.ppt and .pptx files</small>
                                </span>

                            </label>

                        </fieldset>

                    </article>

                </div>

                <aside class="admin-settings-side">

                    <!-- Feature controls -->
                    <article class="admin-panel admin-settings-section">

                        <div class="admin-panel-header">

                            <div>
                                <span class="admin-label">
                                    Access
                                </span>

                                <h2>Feature controls</h2>
                            </div>

                        </div>

                        <div class="admin-toggle-list">

                            <label class="admin-toggle-item">

                                <span>
                                    <strong>User registration</strong>

                                    <small>
                                        Allow new users to create accounts.
                                    </small>
                                </span>

                                <input
                                    type="checkbox"
                                    id="registrationEnabled"
                                    name="registrationEnabled"
                                    checked
                                >

                                <span class="admin-toggle-control"></span>

                            </label>

                            <label class="admin-toggle-item">

                                <span>
                                    <strong>AI Tutor</strong>

                                    <small>
                                        Enable AI-assisted study responses.
                                    </small>
                                </span>

                                <input
                                    type="checkbox"
                                    id="aiTutorEnabled"
                                    name="aiTutorEnabled"
                                    checked
                                >

                                <span class="admin-toggle-control"></span>

                            </label>

                            <label class="admin-toggle-item">

                                <span>
                                    <strong>Quiz generation</strong>

                                    <small>
                                        Allow users to generate quizzes.
                                    </small>
                                </span>

                                <input
                                    type="checkbox"
                                    id="quizGenerationEnabled"
                                    name="quizGenerationEnabled"
                                    checked
                                >

                                <span class="admin-toggle-control"></span>

                            </label>

                            <label class="admin-toggle-item">

                                <span>
                                    <strong>Flashcard generation</strong>

                                    <small>
                                        Allow automatic flashcard creation.
                                    </small>
                                </span>

                                <input
                                    type="checkbox"
                                    id="flashcardGenerationEnabled"
                                    name="flashcardGenerationEnabled"
                                    checked
                                >

                                <span class="admin-toggle-control"></span>

                            </label>

                            <label class="admin-toggle-item danger-toggle">

                                <span>
                                    <strong>Maintenance mode</strong>

                                    <small>
                                        Temporarily restrict student access.
                                    </small>
                                </span>

                                <input
                                    type="checkbox"
                                    id="maintenanceMode"
                                    name="maintenanceMode"
                                >

                                <span class="admin-toggle-control"></span>

                            </label>

                        </div>

                    </article>

                    <!-- Moderation settings -->
                    <article class="admin-panel admin-settings-section">

                        <div class="admin-panel-header">

                            <div>
                                <span class="admin-label">
                                    Moderation
                                </span>

                                <h2>Content review</h2>
                            </div>

                        </div>

                        <div class="admin-settings-field">

                            <label for="defaultContentStatus">
                                New upload status
                            </label>

                            <select
                                id="defaultContentStatus"
                                name="defaultContentStatus"
                            >
                                <option value="processing" selected>
                                    Processing
                                </option>

                                <option value="approved">
                                    Approved automatically
                                </option>

                                <option value="pending">
                                    Pending review
                                </option>
                            </select>

                        </div>

                        <label class="admin-toggle-item compact">

                            <span>
                                <strong>Require admin approval</strong>

                                <small>
                                    Review documents before students use them.
                                </small>
                            </span>

                            <input
                                type="checkbox"
                                id="requireContentApproval"
                                name="requireContentApproval"
                                checked
                            >

                            <span class="admin-toggle-control"></span>

                        </label>

                    </article>

                    <!-- Danger zone -->
                    <article class="admin-panel admin-settings-section admin-danger-zone">

                        <div class="admin-panel-header">

                            <div>
                                <span class="admin-label">
                                    Danger zone
                                </span>

                                <h2>System actions</h2>

                                <p>
                                    These actions can affect the whole
                                    frontend administration demo.
                                </p>
                            </div>

                        </div>

                        <button
                            type="button"
                            class="admin-danger-button"
                            id="clearAdminDemoData"
                        >
                            <i data-lucide="database-zap"></i>

                            <span>
                                <strong>Clear demo settings</strong>
                                <small>
                                    Remove saved settings from this browser.
                                </small>
                            </span>
                        </button>

                    </article>

                </aside>

            </section>

        </form>

    </main>

</div>

<?php include("../components/confirm-modal.php"); ?>
<?php include("../components/toast.php"); ?>

<script src="../assets/js/crud.js?v=15"></script>
<script src="../assets/js/admin-settings.js?v=1"></script>

<script>
    lucide.createIcons();
</script>

</body>
</html>