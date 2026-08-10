<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Flashcards | StudyMate</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/flashcards.css">
    <link rel="stylesheet" href="../assets/css/crud.css">

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<div class="dashboard">

    <?php include("../components/dashboard-sidebar.php"); ?>

    <main class="main">

        <?php include("../components/dashboard-topbar.php"); ?>

        <section class="flashcards-header">

            <div>
                <span class="page-label">
                    Revision workspace
                </span>

                <h1>Flashcards</h1>

                <p>
                    Review important concepts from your uploaded documents
                    with focused, interactive study cards.
                </p>
            </div>

            <button
                type="button"
                class="generate-flashcards-button"
                id="openFlashcardModal"
            >
                <i data-lucide="plus"></i>
                Create flashcard
            </button>

        </section>

        <section class="flashcards-toolbar">

            <div class="flashcards-search">
                <i data-lucide="search"></i>

                <input
                    type="search"
                    id="flashcardSearch"
                    placeholder="Search flashcards..."
                >
            </div>

            <div class="flashcards-filters">

                <select id="deckFilter">
                    <option value="all">All decks</option>
                    <option value="Software Engineering">
                        Software Engineering
                    </option>
                    <option value="Calculus">
                        Calculus
                    </option>
                </select>

                <select id="difficultyFilter">
                    <option value="all">All difficulties</option>
                    <option value="Easy">Easy</option>
                    <option value="Medium">Medium</option>
                    <option value="Hard">Hard</option>
                </select>

            </div>

        </section>

        <section class="flashcard-overview">

            <article>
                <span>Available cards</span>
                <strong id="availableCardCount">78</strong>
            </article>

            <article>
                <span>Reviewed today</span>
                <strong id="reviewedCardCount">18</strong>
            </article>

            <article>
                <span>Mastered</span>
                <strong>72%</strong>
            </article>

            <article>
                <span>Study streak</span>
                <strong>12 days</strong>
            </article>

        </section>

        <section class="flashcard-study-layout">

            <aside class="flashcard-decks">

                <div class="deck-heading">

                    <div>
                        <span class="page-label">Your decks</span>
                        <h2>Study sets</h2>
                    </div>

                    <button
                        type="button"
                        id="createDeckButton"
                        aria-label="Create deck"
                    >
                        <i data-lucide="plus"></i>
                    </button>

                </div>

                <div
                    class="deck-list"
                    id="deckList"
                >

                    <div
                        class="deck-row active"
                        data-deck-name="Software Engineering"
                    >

                        <button
                            type="button"
                            class="deck-item active"
                        >
                            <span class="deck-icon teal">
                                <i data-lucide="boxes"></i>
                            </span>

                            <span>
                                <strong>Software Engineering</strong>
                                <small>36 cards</small>
                            </span>
                        </button>

                        <div class="crud-action-wrap">

                            <button
                                type="button"
                                class="crud-action-trigger"
                                aria-label="Deck actions"
                            >
                                <i data-lucide="ellipsis"></i>
                            </button>

                            <div class="crud-action-menu">

                                <button
                                    type="button"
                                    class="rename-deck-action"
                                >
                                    <i data-lucide="type"></i>
                                    Rename deck
                                </button>

                                <button
                                    type="button"
                                    class="delete-deck-action danger"
                                >
                                    <i data-lucide="trash-2"></i>
                                    Delete deck
                                </button>

                            </div>

                        </div>

                    </div>

                    <div
                        class="deck-row"
                        data-deck-name="Calculus"
                    >

                        <button
                            type="button"
                            class="deck-item"
                        >
                            <span class="deck-icon violet">
                                <i data-lucide="sigma"></i>
                            </span>

                            <span>
                                <strong>Calculus</strong>
                                <small>42 cards</small>
                            </span>
                        </button>

                        <div class="crud-action-wrap">

                            <button
                                type="button"
                                class="crud-action-trigger"
                                aria-label="Deck actions"
                            >
                                <i data-lucide="ellipsis"></i>
                            </button>

                            <div class="crud-action-menu">

                                <button
                                    type="button"
                                    class="rename-deck-action"
                                >
                                    <i data-lucide="type"></i>
                                    Rename deck
                                </button>

                                <button
                                    type="button"
                                    class="delete-deck-action danger"
                                >
                                    <i data-lucide="trash-2"></i>
                                    Delete deck
                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </aside>

            <section class="study-card-panel">

                <div class="study-card-topbar">

                    <div>
                        <span
                            class="page-label"
                            id="activeDeckLabel"
                        >
                            Software Engineering
                        </span>

                        <h2 id="activeDeckTitle">
                            Design pattern concepts
                        </h2>
                    </div>

                    <div class="study-card-actions">

                        <button
                            type="button"
                            id="shuffleCardsButton"
                        >
                            <i data-lucide="shuffle"></i>
                            Shuffle
                        </button>

                        <button
                            type="button"
                            id="restartCardsButton"
                        >
                            <i data-lucide="rotate-ccw"></i>
                            Restart
                        </button>

                        <div class="crud-action-wrap">

                            <button
                                type="button"
                                class="crud-action-trigger"
                                aria-label="Flashcard actions"
                            >
                                <i data-lucide="ellipsis"></i>
                            </button>

                            <div class="crud-action-menu">

                                <button
                                    type="button"
                                    class="edit-flashcard-action"
                                >
                                    <i data-lucide="pencil"></i>
                                    Edit flashcard
                                </button>

                                <button
                                    type="button"
                                    class="duplicate-flashcard-action"
                                >
                                    <i data-lucide="copy"></i>
                                    Duplicate
                                </button>

                                <button
                                    type="button"
                                    class="delete-flashcard-action danger"
                                >
                                    <i data-lucide="trash-2"></i>
                                    Delete
                                </button>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="flashcard-progress-copy">
                    <span id="flashcardPosition">Card 1 of 2</span>
                    <strong id="flashcardPercentage">50%</strong>
                </div>

                <div class="flashcard-progress-track">
                    <div
                        id="flashcardProgressBar"
                        style="width: 50%"
                    ></div>
                </div>

                <div class="flashcard-stage">

                    <button
                        type="button"
                        class="flashcard"
                        id="flashcard"
                        data-card-id="1"
                        data-deck="Software Engineering"
                        data-difficulty="Medium"
                        data-question="What is the main purpose of the Observer pattern?"
                        data-answer="The Observer pattern creates a one-to-many dependency so that observers are notified when the subject changes."
                    >

                        <div class="flashcard-face flashcard-front">

                            <span
                                class="difficulty-badge medium"
                                id="frontDifficulty"
                            >
                                Medium
                            </span>

                            <small>Question</small>

                            <h3 id="flashcardQuestion">
                                What is the main purpose of the Observer pattern?
                            </h3>

                            <span class="flip-hint">
                                Click to reveal the answer
                            </span>

                        </div>

                        <div class="flashcard-face flashcard-back">

                            <span
                                class="difficulty-badge medium"
                                id="backDifficulty"
                            >
                                Medium
                            </span>

                            <small>Answer</small>

                            <p id="flashcardAnswer">
                                The Observer pattern creates a one-to-many
                                dependency so that observers are notified when
                                the subject changes.
                            </p>

                            <span class="flip-hint">
                                Click to return to the question
                            </span>

                        </div>

                    </button>

                </div>

                <div class="flashcard-rating">

                    <button
                        type="button"
                        class="rating-button hard"
                        data-rating="Hard"
                    >
                        <i data-lucide="x"></i>
                        Hard
                    </button>

                    <button
                        type="button"
                        class="rating-button medium"
                        data-rating="Medium"
                    >
                        <i data-lucide="minus"></i>
                        Medium
                    </button>

                    <button
                        type="button"
                        class="rating-button easy"
                        data-rating="Easy"
                    >
                        <i data-lucide="check"></i>
                        Easy
                    </button>

                </div>

                <div class="flashcard-navigation">

                    <button
                        type="button"
                        id="previousCardButton"
                    >
                        <i data-lucide="arrow-left"></i>
                        Previous
                    </button>

                    <button
                        type="button"
                        class="next-card-button"
                        id="nextCardButton"
                    >
                        Next card
                        <i data-lucide="arrow-right"></i>
                    </button>

                </div>

            </section>

        </section>

    </main>

</div>

<!-- Create/Edit Flashcard Modal -->
<div
    class="flashcard-modal"
    id="flashcardModal"
>

    <div
        class="flashcard-modal-overlay"
        id="flashcardModalOverlay"
    ></div>

    <div class="flashcard-modal-card">

        <div class="flashcard-modal-header">

            <div>
                <span class="page-label">
                    Flashcard management
                </span>

                <h2 id="flashcardModalTitle">
                    Create a flashcard
                </h2>

                <p id="flashcardModalDescription">
                    Add a question and answer to one of your decks.
                </p>
            </div>

            <button
                type="button"
                class="flashcard-modal-close"
                id="closeFlashcardModal"
                aria-label="Close flashcard modal"
            >
                <i data-lucide="x"></i>
            </button>

        </div>

        <form id="flashcardForm">

            <div class="flashcard-form-group">

                <label for="flashcardDeck">
                    Deck
                </label>

                <select
                    id="flashcardDeck"
                    required
                >
                    <option value="">Select a deck</option>

                    <option value="Software Engineering">
                        Software Engineering
                    </option>

                    <option value="Calculus">
                        Calculus
                    </option>
                </select>

            </div>

            <div class="flashcard-form-group">

                <label for="flashcardDifficulty">
                    Difficulty
                </label>

                <select
                    id="flashcardDifficulty"
                    required
                >
                    <option value="">Select difficulty</option>
                    <option value="Easy">Easy</option>
                    <option value="Medium">Medium</option>
                    <option value="Hard">Hard</option>
                </select>

            </div>

            <div class="flashcard-form-group">

                <label for="flashcardQuestionInput">
                    Question
                </label>

                <textarea
                    id="flashcardQuestionInput"
                    rows="4"
                    placeholder="Write the flashcard question"
                    required
                ></textarea>

            </div>

            <div class="flashcard-form-group">

                <label for="flashcardAnswerInput">
                    Answer
                </label>

                <textarea
                    id="flashcardAnswerInput"
                    rows="5"
                    placeholder="Write the flashcard answer"
                    required
                ></textarea>

            </div>

            <div class="flashcard-modal-actions">

                <button
                    type="button"
                    class="flashcard-cancel-button"
                    id="cancelFlashcardModal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="flashcard-save-button"
                >
                    <i data-lucide="save"></i>

                    <span id="flashcardSubmitText">
                        Save flashcard
                    </span>
                </button>

            </div>

        </form>

    </div>

</div>

<?php include("../components/confirm-modal.php"); ?>
<?php include("../components/toast.php"); ?>

<script src="../assets/js/crud.js?v=5"></script>
<script src="../assets/js/flashcards.js?v=5"></script>

<script>
    lucide.createIcons();
</script>

</body>
</html>