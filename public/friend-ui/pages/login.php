<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Sign In | StudyMate</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/login.css">
</head>

<body class="login-page">

<main class="login-layout">

    <section class="login-visual">

        <a href="../index.php" class="login-logo">
            <span class="login-logo-mark">S</span>

            <span class="login-logo-text">
                <strong>StudyMate</strong>
                <small>Learning workspace</small>
            </span>
        </a>

        <div class="visual-content">

            <span class="visual-label">
                Your academic workspace
            </span>

            <h1>
                Continue where your
                <span>learning left off.</span>
            </h1>

            <p>
                Return to your courses, documents, summaries,
                flashcards and quizzes from one focused workspace.
            </p>

            <div class="workspace-card">

                <div class="workspace-card-header">
                    <div>
                        <span>Current course</span>
                        <h3>Database Systems</h3>
                    </div>

                    <div class="workspace-badge">
                        72%
                    </div>
                </div>

                <div class="workspace-stats">

                    <article>
                        <span>Documents</span>
                        <strong>12</strong>
                    </article>

                    <article>
                        <span>Flashcards</span>
                        <strong>48</strong>
                    </article>

                    <article>
                        <span>Quiz score</span>
                        <strong>86%</strong>
                    </article>

                </div>

                <div class="workspace-progress">
                    <div class="progress-copy">
                        <span>Weekly study progress</span>
                        <strong>5 of 7 goals completed</strong>
                    </div>

                    <div class="progress-track">
                        <div class="progress-value"></div>
                    </div>
                </div>

            </div>

        </div>

        <p class="visual-footer">
            Designed for focused study and exam preparation.
        </p>

    </section>

    <section class="login-form-section">

        <div class="login-card">

            <a href="../index.php" class="back-home">
                ← Back to home
            </a>

            <div class="login-card-heading">
                <span>Welcome back</span>

                <h2>Sign in to StudyMate</h2>

                <p>
                    Enter your details to continue to your workspace.
                </p>
            </div>

            <form class="login-form" action="dashboard.php" method="POST">

                <div class="input-group">
                    <label for="email">
                        Email address
                    </label>

                    <div class="input-control">
                        <span class="input-icon">@</span>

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

                <div class="input-group">
                    <div class="password-heading">
                        <label for="password">
                            Password
                        </label>

                        <a href="#">
                            Forgot password?
                        </a>
                    </div>

                    <div class="input-control">
                        <span class="input-icon">⌁</span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >
                    </div>
                </div>

                <label class="remember-control">
                    <input
                        type="checkbox"
                        name="remember"
                    >

                    <span>Keep me signed in</span>
                </label>

                <button
                    type="submit"
                    class="sign-in-button"
                >
                    Sign in
                    <span>↗</span>
                </button>

            </form>

            <div class="login-divider">
                <span>or</span>
            </div>

            <button
                type="button"
                class="google-login-button"
            >
                <span class="google-icon">G</span>
                Continue with Google
            </button>

            <p class="account-link">
                New to StudyMate?
                <a href="register.php">
                    Create an account
                </a>
            </p>

        </div>

    </section>

</main>

</body>
</html>