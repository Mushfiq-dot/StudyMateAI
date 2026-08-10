<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Quizzes | StudyMate</title>

    <link
        rel="stylesheet"
        href="../assets/css/dashboard.css"
    >

    <link
        rel="stylesheet"
        href="../assets/css/quizzes.css"
    >

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<div class="dashboard">

    <?php include("../components/dashboard-sidebar.php"); ?>

    <main class="main">

        <?php include("../components/dashboard-topbar.php"); ?>

        <!-- ==========================================
             PAGE HEADER
        ========================================== -->

        <section class="quizzes-header">

            <div>

                <span class="page-label">
                    Practice workspace
                </span>

                <h1>Quizzes</h1>

                <p>
                    Test your understanding with practice quizzes
                    generated from your courses and study materials.
                </p>

            </div>

            <button
                type="button"
                class="generate-quiz-button"
                id="openQuizModal"
            >
                <i data-lucide="sparkles"></i>

                Generate quiz
            </button>

        </section>

        <!-- ==========================================
             SEARCH / FILTER
        ========================================== -->

        <section class="quizzes-toolbar">

            <div class="quizzes-search">

                <i data-lucide="search"></i>

                <input
                    type="search"
                    id="quizSearch"
                    placeholder="Search quizzes..."
                >

            </div>

            <div class="quizzes-filters">

                <select id="courseFilter">

                    <option value="all">
                        All courses
                    </option>

                    <option value="software-engineering">
                        Software Engineering
                    </option>

                    <option value="database-systems">
                        Database Systems
                    </option>

                    <option value="calculus">
                        Calculus
                    </option>

                </select>

                <select id="difficultyFilter">

                    <option value="all">
                        All difficulties
                    </option>

                    <option value="easy">
                        Easy
                    </option>

                    <option value="medium">
                        Medium
                    </option>

                    <option value="hard">
                        Hard
                    </option>

                </select>

            </div>

        </section>

        <!-- ==========================================
             OVERVIEW
        ========================================== -->

        <section class="quiz-overview">

            <article>

                <span>
                    Available quizzes
                </span>

                <strong id="availableQuizCount">
                    3
                </strong>

            </article>

            <article>

                <span>
                    Completed
                </span>

                <strong>
                    12
                </strong>

            </article>

            <article>

                <span>
                    Average score
                </span>

                <strong>
                    84%
                </strong>

            </article>

            <article>

                <span>
                    Best score
                </span>

                <strong>
                    96%
                </strong>

            </article>

        </section>

        <!-- ==========================================
             QUIZ CARDS
        ========================================== -->

        <section
            class="quiz-grid"
            id="quizGrid"
        >

            <!-- QUIZ 1 -->

            <article
                class="quiz-card"
                data-title="software testing fundamentals"
                data-course="software-engineering"
                data-difficulty="easy"
            >

                <div class="quiz-card-top">

                    <span class="quiz-course-badge coral">
                        CSE327
                    </span>

                    <span class="quiz-difficulty easy">
                        Easy
                    </span>

                </div>

                <div class="quiz-card-content">

                    <h2>
                        Software Testing Fundamentals
                    </h2>

                    <p>
                        Review unit testing, integration testing,
                        verification, validation and testing strategies.
                    </p>

                </div>

                <div class="quiz-card-meta">

                    <span>
                        <i data-lucide="list-checks"></i>
                        5 questions
                    </span>

                    <span>
                        <i data-lucide="clock-3"></i>
                        18 minutes
                    </span>

                </div>

                <div class="quiz-card-footer">

                    <div>

                        <small>
                            Software Engineering
                        </small>

                        <strong>
                            Practice Quiz
                        </strong>

                    </div>

                    <a
                        href="take-quiz.php"
                        class="start-quiz-button"
                    >
                        Start quiz

                        <i data-lucide="arrow-right"></i>
                    </a>

                </div>

            </article>

            <!-- QUIZ 2 -->

            <article
                class="quiz-card"
                data-title="database normalization challenge"
                data-course="database-systems"
                data-difficulty="medium"
            >

                <div class="quiz-card-top">

                    <span class="quiz-course-badge teal">
                        CSE311
                    </span>

                    <span class="quiz-difficulty medium">
                        Medium
                    </span>

                </div>

                <div class="quiz-card-content">

                    <h2>
                        Database Normalization Challenge
                    </h2>

                    <p>
                        Practice functional dependencies,
                        1NF, 2NF, 3NF and normalization concepts.
                    </p>

                </div>

                <div class="quiz-card-meta">

                    <span>
                        <i data-lucide="list-checks"></i>
                        10 questions
                    </span>

                    <span>
                        <i data-lucide="clock-3"></i>
                        20 minutes
                    </span>

                </div>

                <div class="quiz-card-footer">

                    <div>

                        <small>
                            Database Systems
                        </small>

                        <strong>
                            Practice Quiz
                        </strong>

                    </div>

                    <a
                        href="take-quiz.php"
                        class="start-quiz-button"
                    >
                        Start quiz

                        <i data-lucide="arrow-right"></i>
                    </a>

                </div>

            </article>

            <!-- QUIZ 3 -->

            <article
                class="quiz-card"
                data-title="integration techniques"
                data-course="calculus"
                data-difficulty="hard"
            >

                <div class="quiz-card-top">

                    <span class="quiz-course-badge violet">
                        MAT120
                    </span>

                    <span class="quiz-difficulty hard">
                        Hard
                    </span>

                </div>

                <div class="quiz-card-content">

                    <h2>
                        Integration Techniques
                    </h2>

                    <p>
                        Test your knowledge of substitution,
                        integration by parts and definite integrals.
                    </p>

                </div>

                <div class="quiz-card-meta">

                    <span>
                        <i data-lucide="list-checks"></i>
                        8 questions
                    </span>

                    <span>
                        <i data-lucide="clock-3"></i>
                        25 minutes
                    </span>

                </div>

                <div class="quiz-card-footer">

                    <div>

                        <small>
                            Calculus
                        </small>

                        <strong>
                            Practice Quiz
                        </strong>

                    </div>

                    <a
                        href="take-quiz.php"
                        class="start-quiz-button"
                    >
                        Start quiz

                        <i data-lucide="arrow-right"></i>
                    </a>

                </div>

            </article>

        </section>

        <!-- ==========================================
             EMPTY SEARCH RESULT
        ========================================== -->

        <div
            class="quiz-empty-state"
            id="quizEmptyState"
            hidden
        >

            <i data-lucide="clipboard-x"></i>

            <strong>
                No quizzes found
            </strong>

            <p>
                Try changing the search or filter options.
            </p>

        </div>

    </main>

</div>

<!-- ==========================================
     GENERATE QUIZ MODAL
========================================== -->

<div
    class="quiz-modal"
    id="quizModal"
>

    <div
        class="quiz-modal-overlay"
        id="quizModalOverlay"
    ></div>

    <div class="quiz-modal-card">

        <div class="quiz-modal-header">

            <div>

                <span class="page-label">
                    Quiz generator
                </span>

                <h2>
                    Generate a quiz
                </h2>

                <p>
                    Choose the course, difficulty and number
                    of questions.
                </p>

            </div>

            <button
                type="button"
                class="quiz-modal-close"
                id="closeQuizModal"
                aria-label="Close quiz modal"
            >
                <i data-lucide="x"></i>
            </button>

        </div>

        <form id="quizGeneratorForm">

            <div class="quiz-form-group">

                <label for="quizTitle">
                    Quiz title
                </label>

                <input
                    type="text"
                    id="quizTitle"
                    placeholder="Example: Database Revision Quiz"
                    required
                >

            </div>

            <div class="quiz-form-grid">

                <div class="quiz-form-group">

                    <label for="quizCourse">
                        Course
                    </label>

                    <select
                        id="quizCourse"
                        required
                    >

                        <option value="">
                            Choose course
                        </option>

                        <option value="Software Engineering">
                            Software Engineering
                        </option>

                        <option value="Database Systems">
                            Database Systems
                        </option>

                        <option value="Calculus">
                            Calculus
                        </option>

                    </select>

                </div>

                <div class="quiz-form-group">

                    <label for="quizDifficulty">
                        Difficulty
                    </label>

                    <select
                        id="quizDifficulty"
                        required
                    >

                        <option value="easy">
                            Easy
                        </option>

                        <option value="medium">
                            Medium
                        </option>

                        <option value="hard">
                            Hard
                        </option>

                    </select>

                </div>

            </div>

            <div class="quiz-form-group">

                <label for="quizQuestionCount">
                    Number of questions
                </label>

                <select
                    id="quizQuestionCount"
                    required
                >

                    <option value="5">
                        5 questions
                    </option>

                    <option value="10">
                        10 questions
                    </option>

                    <option value="15">
                        15 questions
                    </option>

                    <option value="20">
                        20 questions
                    </option>

                </select>

            </div>

            <div class="quiz-modal-actions">

                <button
                    type="button"
                    class="quiz-cancel-button"
                    id="cancelQuizModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="quiz-generate-button"
                >
                    <i data-lucide="sparkles"></i>

                    Generate quiz
                </button>

            </div>

        </form>

    </div>

</div>

<!-- ==========================================
     TOAST
========================================== -->

<div
    class="quiz-toast"
    id="quizToast"
>

    <i data-lucide="circle-check"></i>

    <span>
        Action completed.
    </span>

</div>

<script src="../assets/js/quizzes.js?v=20"></script>

<script>
    lucide.createIcons();
</script>

</body>

</html>