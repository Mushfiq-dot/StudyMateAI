<?php
session_start();

/*
|--------------------------------------------------------------------------
| Temporary frontend quiz data
|--------------------------------------------------------------------------
| Later:
| $quizId = $_GET["id"];
| Fetch quiz + questions from MySQL.
*/

$quizTitle = "Software Testing Fundamentals";
$courseCode = "CSE327";
$difficulty = "Easy";

$questions = [
    [
        "question" => "What is the main purpose of unit testing?",
        "options" => [
            "To test individual components or functions",
            "To test the whole system at once",
            "To deploy the application",
            "To design the database"
        ],
        "answer" => 0
    ],
    [
        "question" => "Which testing level checks interaction between combined modules?",
        "options" => [
            "Unit testing",
            "Integration testing",
            "Acceptance testing",
            "Static testing"
        ],
        "answer" => 1
    ],
    [
        "question" => "Verification mainly asks which question?",
        "options" => [
            "Are we building the right product?",
            "Are we building the product right?",
            "Is the database normalized?",
            "Is the UI responsive?"
        ],
        "answer" => 1
    ],
    [
        "question" => "Validation is mainly concerned with:",
        "options" => [
            "Whether the product meets user needs",
            "Whether syntax errors exist",
            "Whether the server is running",
            "Whether the code is formatted"
        ],
        "answer" => 0
    ],
    [
        "question" => "A test plan normally describes:",
        "options" => [
            "Testing scope, strategy, resources, and schedule",
            "Only source code",
            "Only database tables",
            "Only deployment commands"
        ],
        "answer" => 0
    ]
];

$totalQuestions = count($questions);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title><?php echo htmlspecialchars($quizTitle); ?> | StudyMate</title>

    <link
        rel="stylesheet"
        href="../assets/css/dashboard.css"
    >

    <link
        rel="stylesheet"
        href="../assets/css/take-quiz.css"
    >

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<div class="dashboard">

    <?php include("../components/dashboard-sidebar.php"); ?>

    <main class="main">

        <?php include("../components/dashboard-topbar.php"); ?>

        <section class="take-quiz-header">

            <div>

                <a
                    href="quizzes.php"
                    class="quiz-back-link"
                >
                    <i data-lucide="arrow-left"></i>
                    Back to quizzes
                </a>

                <span class="page-label">
                    <?php echo htmlspecialchars($courseCode); ?>
                    ·
                    <?php echo htmlspecialchars($difficulty); ?>
                </span>

                <h1>
                    <?php echo htmlspecialchars($quizTitle); ?>
                </h1>

                <p>
                    Answer each question carefully.
                    You can move backward and forward before submitting.
                </p>

            </div>

            <div class="quiz-header-status">

                <span>
                    <i data-lucide="list-checks"></i>

                    <strong id="quizQuestionCounter">
                        1 / <?php echo $totalQuestions; ?>
                    </strong>
                </span>

                <span>
                    <i data-lucide="clock-3"></i>

                    <strong id="quizTimer">
                        18:00
                    </strong>
                </span>

            </div>

        </section>

        <section class="quiz-progress-section">

            <div class="quiz-progress-copy">

                <span>
                    Quiz progress
                </span>

                <strong id="quizProgressText">
                    20%
                </strong>

            </div>

            <div class="quiz-progress-track">

                <div
                    id="quizProgressBar"
                    style="width: 20%;"
                ></div>

            </div>

        </section>

        <section class="take-quiz-layout">

            <article class="quiz-question-panel">

                <div class="quiz-question-topbar">

                    <span
                        class="quiz-question-number"
                        id="quizQuestionNumber"
                    >
                        Question 1
                    </span>

                    <span class="quiz-difficulty-badge easy">
                        <?php echo htmlspecialchars($difficulty); ?>
                    </span>

                </div>

                <h2 id="quizQuestionText">
                    <?php
                    echo htmlspecialchars(
                        $questions[0]["question"]
                    );
                    ?>
                </h2>

                <div
                    class="quiz-options"
                    id="quizOptions"
                >

                    <?php
                    foreach (
                        $questions[0]["options"]
                        as $index => $option
                    ):
                    ?>

                        <button
                            type="button"
                            class="quiz-option"
                            data-option-index="<?php echo $index; ?>"
                        >

                            <span class="quiz-option-letter">
                                <?php
                                echo chr(65 + $index);
                                ?>
                            </span>

                            <span>
                                <?php
                                echo htmlspecialchars($option);
                                ?>
                            </span>

                        </button>

                    <?php endforeach; ?>

                </div>

                <div class="quiz-question-navigation">

                    <button
                        type="button"
                        class="quiz-secondary-button"
                        id="previousQuestionButton"
                        disabled
                    >
                        <i data-lucide="arrow-left"></i>
                        Previous
                    </button>

                    <button
                        type="button"
                        class="quiz-primary-button"
                        id="nextQuestionButton"
                    >
                        Next question
                        <i data-lucide="arrow-right"></i>
                    </button>

                </div>

            </article>

            <aside class="quiz-sidebar-panel">

                <div class="quiz-sidebar-header">

                    <span class="page-label">
                        Navigation
                    </span>

                    <h2>Questions</h2>

                </div>

                <div
                    class="quiz-question-map"
                    id="quizQuestionMap"
                >

                    <?php for ($i = 0; $i < $totalQuestions; $i++): ?>

                        <button
                            type="button"
                            class="quiz-map-button <?php echo $i === 0 ? "active" : ""; ?>"
                            data-question-index="<?php echo $i; ?>"
                        >
                            <?php echo $i + 1; ?>
                        </button>

                    <?php endfor; ?>

                </div>

                <div class="quiz-sidebar-legend">

                    <span>
                        <i class="legend-dot current"></i>
                        Current
                    </span>

                    <span>
                        <i class="legend-dot answered"></i>
                        Answered
                    </span>

                    <span>
                        <i class="legend-dot unanswered"></i>
                        Unanswered
                    </span>

                </div>

                <button
                    type="button"
                    class="quiz-submit-button"
                    id="submitQuizButton"
                >
                    <i data-lucide="send"></i>
                    Submit quiz
                </button>

            </aside>

        </section>

    </main>

</div>

<!-- Result Modal -->
<div
    class="quiz-result-modal"
    id="quizResultModal"
>

    <div class="quiz-result-overlay"></div>

    <div class="quiz-result-card">

        <div class="quiz-result-icon">
            <i data-lucide="trophy"></i>
        </div>

        <span class="page-label">
            Quiz complete
        </span>

        <h2>
            Your result
        </h2>

        <div class="quiz-result-score">

            <strong id="quizFinalScore">
                0%
            </strong>

            <span id="quizFinalCopy">
                0 out of <?php echo $totalQuestions; ?> correct
            </span>

        </div>

        <div class="quiz-result-actions">

            <button
                type="button"
                class="quiz-secondary-button"
                id="restartQuizButton"
            >
                <i data-lucide="rotate-ccw"></i>
                Restart quiz
            </button>

            <a
                href="quizzes.php"
                class="quiz-primary-link"
            >
                Back to quizzes
                <i data-lucide="arrow-right"></i>
            </a>

        </div>

    </div>

</div>

<script>
    window.quizData = <?php
        echo json_encode(
            $questions,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES
        );
    ?>;
</script>

<script src="../assets/js/take-quiz.js"></script>

<script>
    lucide.createIcons();
</script>

</body>
</html>