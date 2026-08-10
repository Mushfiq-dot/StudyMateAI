<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyMate AI</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<nav class="site-header">
    <a href="index.php" class="brand">
        <span class="brand-mark">S</span>

        <span class="brand-copy">
            <strong>StudyMate</strong>
            <small>Learning workspace</small>
        </span>
    </a>

    <div class="header-center">
        <a href="#platform">Platform</a>
        <a href="#workflow">Workflow</a>
        <a href="#features">Features</a>
        <a href="#about">About</a>
    </div>

    <div class="header-actions">
        <a href="pages/login.php" class="text-link">Sign in</a>

        <a href="pages/register.php" class="header-cta">
            Create workspace
            <span>↗</span>
        </a>
    </div>
</nav>

<main>

    <section class="hero">

        <div class="hero-copy">

            <span class="eyebrow">
                A focused workspace for serious students
            </span>

            <h1>
                Turn your study material into a
                <span>living workspace.</span>
            </h1>

            <p class="hero-description">
                Organize courses, upload documents, generate summaries,
                create flashcards, practise with quizzes, and ask questions
                from one thoughtfully designed academic platform.
            </p>

            <div class="hero-actions">
                <a href="pages/register.php" class="primary-action">
                    Start your workspace
                    <span>↗</span>
                </a>

                <a href="#platform" class="secondary-action">
                    Explore the platform
                </a>
            </div>

            <div class="hero-note">
                Built for focused study, revision, and exam preparation.
            </div>

        </div>

        <div class="workspace-preview">

            <div class="preview-topbar">
                <div class="window-dots">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                <p>StudyMate Workspace</p>

                <div class="preview-avatar">R</div>
            </div>

            <div class="preview-layout">

                <aside class="preview-sidebar">
                    <div class="sidebar-brand">S</div>

                    <div class="sidebar-line active"></div>
                    <div class="sidebar-line"></div>
                    <div class="sidebar-line"></div>
                    <div class="sidebar-line"></div>
                </aside>

                <div class="preview-main">

                    <div class="preview-heading-row">
                        <div>
                            <span class="preview-label">Current workspace</span>
                            <h3>Database Systems</h3>
                        </div>

                        <button type="button">Upload notes</button>
                    </div>

                    <div class="preview-stats">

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

                    <div class="preview-grid">

                        <article class="document-card">
                            <div class="document-icon">PDF</div>

                            <div>
                                <strong>Normalization Notes</strong>
                                <span>Processed • 18 pages</span>
                            </div>

                            <span class="card-arrow">↗</span>
                        </article>

                        <article class="insight-card">
                            <span class="insight-label">Study insight</span>

                            <h4>
                                Review functional dependencies before your next quiz.
                            </h4>

                            <div class="progress-track">
                                <div class="progress-value"></div>
                            </div>

                            <small>Weekly progress: 72%</small>
                        </article>

                    </div>

                </div>

            </div>

        </div>

    </section>  
 

    <section class="platform-section" id="platform">

        <div class="section-heading">
            <span>Designed around your workflow</span>

            <h2>
                One place for every stage of studying.
            </h2>

            <p>
                Move naturally from uploaded material to understanding,
                revision, practice, and progress tracking.
            </p>
        </div>

        <div class="feature-grid">

            <article class="feature-card">
                <span class="feature-number">01</span>
                <h3>Organize by course</h3>
                <p>
                    Keep every document, summary, quiz, and study session
                    connected to the correct subject.
                </p>
            </article>

            <article class="feature-card">
                <span class="feature-number">02</span>
                <h3>Work with your notes</h3>
                <p>
                    Upload PDF and DOCX materials and transform them into
                    useful study resources.
                </p>
            </article>

            <article class="feature-card">
                <span class="feature-number">03</span>
                <h3>Build understanding</h3>
                <p>
                    Generate summaries, ask document-based questions,
                    and review important concepts.
                </p>
            </article>

            <article class="feature-card">
                <span class="feature-number">04</span>
                <h3>Practise deliberately</h3>
                <p>
                    Create flashcards and quizzes that support focused
                    exam preparation.
                </p>
            </article>

        </div>

    </section>

</main>

<footer class="site-footer" id="about">
    <div>
        <a href="index.php" class="footer-brand">
            StudyMate
        </a>

        <p>
            A thoughtful academic workspace for modern students.
        </p>
    </div>

    <span>© <?= date('Y') ?> StudyMate</span>
</footer>

</body>
</html>