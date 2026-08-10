<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Create Account | StudyMate</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/register.css">
</head>

<body class="register-page">

<main class="register-layout">

    <section class="register-visual">

        <a href="../index.php" class="register-logo">
            <span class="register-logo-mark">S</span>

            <span class="register-logo-text">
                <strong>StudyMate</strong>
                <small>Learning workspace</small>
            </span>
        </a>

        <div class="register-visual-content">

            <span class="register-label">
                Build your academic workspace
            </span>

            <h1>
                Create a better system
                <span>for learning.</span>
            </h1>

            <p>
                Organize your courses, upload study materials, create
                revision resources, and track your progress from one
                focused workspace.
            </p>

            <div class="register-preview">

                <div class="preview-header">
                    <div>
                        <span>New workspace</span>
                        <h3>Your semester overview</h3>
                    </div>

                    <span class="preview-status">
                        Ready
                    </span>
                </div>

                <div class="preview-courses">

                    <article>
                        <span class="course-code">CSE311</span>

                        <div>
                            <strong>Database Systems</strong>
                            <small>12 documents</small>
                        </div>
                    </article>

                    <article>
                        <span class="course-code">CSE327</span>

                        <div>
                            <strong>Software Engineering</strong>
                            <small>8 documents</small>
                        </div>
                    </article>

                    <article>
                        <span class="course-code">MAT120</span>

                        <div>
                            <strong>Calculus</strong>
                            <small>15 documents</small>
                        </div>
                    </article>

                </div>

            </div>

        </div>

        <p class="register-visual-footer">
            Designed for focused study and exam preparation.
        </p>

    </section>

    <section class="register-form-section">

        <div class="register-card">

            <a href="../index.php" class="register-back-home">
                ← Back to home
            </a>

            <div class="register-card-heading">
                <span>Get started</span>

                <h2>Create your account</h2>

                <p>
                    Enter your details to build your StudyMate workspace.
                </p>
            </div>

            <form
                class="register-form"
                action=""
                method="POST"
            >

                <div class="register-input-group">
                    <label for="full_name">
                        Full name
                    </label>

                    <div class="register-input-control">
                        <span class="register-input-icon">◎</span>

                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            required
                        >
                    </div>
                </div>

                <div class="register-input-group">
                    <label for="email">
                        Email address
                    </label>

                    <div class="register-input-control">
                        <span class="register-input-icon">@</span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="you@example.com"
                            autocomplete="email"
                            required
                        >
                    </div>
                </div>

                <div class="register-input-group">
                    <label for="password">
                        Password
                    </label>

                    <div class="register-input-control">
                        <span class="register-input-icon">⌁</span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Create a strong password"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <small class="password-hint">
                        Use at least 8 characters.
                    </small>
                </div>

                <div class="register-input-group">
                    <label for="confirm_password">
                        Confirm password
                    </label>

                    <div class="register-input-control">
                        <span class="register-input-icon">✓</span>

                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Enter your password again"
                            autocomplete="new-password"
                            required
                        >
                    </div>
                </div>

                <label class="terms-control">
                    <input
                        type="checkbox"
                        name="terms"
                        required
                    >

                    <span>
                        I agree to the Terms of Service and Privacy Policy.
                    </span>
                </label>

                <button
                    type="submit"
                    class="create-account-button"
                >
                    Create account
                    <span>↗</span>
                </button>

            </form>

            <div class="register-divider">
                <span>or</span>
            </div>

            <button
                type="button"
                class="register-google-button"
            >
                <span class="register-google-icon">G</span>
                Continue with Google
            </button>

            <p class="register-account-link">
                Already have an account?

                <a href="login.php">
                    Sign in
                </a>
            </p>

        </div>

    </section>

</main>

</body>
</html>