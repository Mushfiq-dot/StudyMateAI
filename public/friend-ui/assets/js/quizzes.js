document.addEventListener("DOMContentLoaded", () => {

    /* ==========================================
       ELEMENT LOOKUPS
       (all ids verified against quizzes.php)
    ========================================== */

    const quizModal = document.getElementById("quizModal");
    const openQuizModalButton = document.getElementById("openQuizModal");
    const closeQuizModalButton = document.getElementById("closeQuizModal");
    const cancelQuizModalButton = document.getElementById("cancelQuizModal");
    const quizModalOverlay = document.getElementById("quizModalOverlay");

    const quizGeneratorForm = document.getElementById("quizGeneratorForm");
    const quizList = document.getElementById("quizList");

    const quizTitleInput = document.getElementById("quizTitle");
    const quizCourseInput = document.getElementById("quizCourse");
    const quizDocumentInput = document.getElementById("quizDocument");
    const quizDifficultyInput = document.getElementById("quizDifficulty");
    const questionCountInput = document.getElementById("questionCount");
    const timeLimitInput = document.getElementById("timeLimit");

    const modalTitle = document.getElementById("quizModalTitle");
    const modalDescription = document.getElementById("quizModalDescription");
    const submitText = document.getElementById("quizSubmitText");

    const quizSearch = document.getElementById("quizSearch");
    const courseFilter = document.getElementById("courseFilter");
    const difficultyFilter = document.getElementById("difficultyFilter");

    const availableQuizCount = document.getElementById("availableQuizCount");

    // Fail loud in the console instead of failing silently — this is the
    // single most useful line for catching "wrong id" bugs like the one
    // that caused new cards to silently not appear.
    if (!quizList) {
        console.error(
            "[quizzes.js] Could not find #quizList in the DOM. " +
            "New quiz cards cannot be inserted. Check that the " +
            "container in quizzes.php still has id=\"quizList\" and " +
            "that no other included component reuses that id."
        );
    }

    if (!quizGeneratorForm) {
        console.error(
            "[quizzes.js] Could not find #quizGeneratorForm. " +
            "The create/edit quiz form will not work."
        );
    }

    let editingCard = null;

    /* ==========================================
       HELPERS
    ========================================== */

    function showToast(title, message) {
        if (typeof window.showCrudToast === "function") {
            window.showCrudToast(title, message);
        } else {
            console.warn(
                "[quizzes.js] window.showCrudToast is not available " +
                "(is crud.js loaded before quizzes.js, and is toast.php included?)"
            );
        }
    }

    function refreshIcons() {
        if (window.lucide && typeof window.lucide.createIcons === "function") {
            window.lucide.createIcons();
        }
    }

    function escapeHTML(value) {
        return String(value)
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;")
            .replaceAll("'", "&#039;");
    }

    function getCourseDetails(course) {
        const courses = {
            software: {
                name: "Software Engineering",
                code: "CSE327",
                className: "teal"
            },
            calculus: {
                name: "Calculus",
                code: "MAT120",
                className: "violet"
            }
        };

        return courses[course] || {
            name: "Unassigned",
            code: "COURSE",
            className: "teal"
        };
    }

    /* ==========================================
       MODAL
    ========================================== */

    function resetModal() {
        quizGeneratorForm?.reset();
        editingCard = null;

        if (modalTitle) {
            modalTitle.textContent = "Create a new quiz";
        }

        if (modalDescription) {
            modalDescription.textContent =
                "Choose a document and customise your practice quiz.";
        }

        if (submitText) {
            submitText.textContent = "Save quiz";
        }

        if (quizDifficultyInput) {
            quizDifficultyInput.value = "medium";
        }

        if (questionCountInput) {
            questionCountInput.value = "10";
        }

        if (timeLimitInput) {
            timeLimitInput.value = "15 minutes";
        }
    }

    function openQuizModal(card = null) {
        resetModal();

        if (card) {
            editingCard = card;

            if (modalTitle) modalTitle.textContent = "Edit quiz";
            if (modalDescription) {
                modalDescription.textContent =
                    "Update the selected quiz information.";
            }
            if (submitText) submitText.textContent = "Update quiz";

            if (quizTitleInput) quizTitleInput.value = card.dataset.quizTitle || "";
            if (quizCourseInput) quizCourseInput.value = card.dataset.quizCourse || "";
            if (quizDocumentInput) quizDocumentInput.value = card.dataset.quizDocument || "";
            if (quizDifficultyInput) quizDifficultyInput.value = card.dataset.quizDifficulty || "medium";
            if (questionCountInput) questionCountInput.value = card.dataset.questionCount || "10";
            if (timeLimitInput) timeLimitInput.value = card.dataset.timeLimit || "15 minutes";
        }

        quizModal?.classList.add("is-open");
        document.body.classList.add("quiz-modal-open");
    }

    function closeQuizModal() {
        quizModal?.classList.remove("is-open");
        document.body.classList.remove("quiz-modal-open");
        resetModal();
    }

    /* ==========================================
       CARD MARKUP
    ========================================== */

    function buildActionMenuHTML() {
        return `
            <div class="crud-action-wrap">
                <button type="button" class="crud-action-trigger" aria-label="Quiz actions">
                    <i data-lucide="ellipsis"></i>
                </button>

                <div class="crud-action-menu">
                    <button type="button" class="edit-quiz-action">
                        <i data-lucide="pencil"></i>
                        Edit quiz
                    </button>

                    <button type="button" class="rename-quiz-action">
                        <i data-lucide="type"></i>
                        Rename quiz
                    </button>

                    <button type="button" class="duplicate-quiz-action">
                        <i data-lucide="copy"></i>
                        Duplicate
                    </button>

                    <button type="button" class="delete-quiz-action danger">
                        <i data-lucide="trash-2"></i>
                        Delete quiz
                    </button>
                </div>
            </div>
        `;
    }

    function applyCardData(card, courseDetails, {
        title,
        course,
        documentName,
        difficulty,
        questionCount,
        timeLimit
    }) {
        card.dataset.quizTitle = title;
        card.dataset.quizCourse = course;
        card.dataset.quizCourseName = courseDetails.name;
        card.dataset.quizCode = courseDetails.code;
        card.dataset.quizDifficulty = difficulty;
        card.dataset.quizDocument = documentName;
        card.dataset.questionCount = questionCount;
        card.dataset.timeLimit = timeLimit;
    }

    function createQuizCard(data) {
        if (!quizList) {
            console.error(
                "[quizzes.js] Cannot create quiz card: #quizList was not found."
            );
            return null;
        }

        const { title, difficulty, documentName, questionCount, timeLimit } = data;
        const courseDetails = getCourseDetails(data.course);

        const card = document.createElement("article");
        card.className = "quiz-card";

        applyCardData(card, courseDetails, data);

        card.innerHTML = `
            <div class="quiz-card-header">
                <span class="quiz-course ${courseDetails.className}">
                    ${escapeHTML(courseDetails.code)}
                </span>

                <div class="quiz-header-actions">
                    <span class="difficulty ${escapeHTML(difficulty)}">
                        ${escapeHTML(difficulty.charAt(0).toUpperCase() + difficulty.slice(1))}
                    </span>

                    ${buildActionMenuHTML()}
                </div>
            </div>

            <div class="quiz-card-content">
                <h2>${escapeHTML(title)}</h2>

                <p>
                    Practice quiz generated from ${escapeHTML(documentName)}.
                </p>
            </div>

            <div class="quiz-meta">
                <span class="quiz-question-count">
                    <i data-lucide="list-checks"></i>
                    ${escapeHTML(questionCount)} questions
                </span>

                <span class="quiz-time-limit">
                    <i data-lucide="clock"></i>
                    ${escapeHTML(timeLimit)}
                </span>

                <span class="quiz-document-name">
                    <i data-lucide="file-text"></i>
                    ${escapeHTML(documentName)}
                </span>
            </div>

            <div class="quiz-progress-copy">
                <span>Best score</span>
                <strong>0%</strong>
            </div>

            <div class="quiz-progress-track">
                <div style="width: 0%"></div>
            </div>

            <div class="quiz-card-actions">
                <button type="button" class="secondary-quiz-button review-quiz-button">
                    <i data-lucide="eye"></i>
                    Review
                </button>

                <button type="button" class="start-quiz-button">
                    Start quiz
                    <i data-lucide="arrow-right"></i>
                </button>
            </div>
        `;

        // Newest quiz first, same as before.
        quizList.prepend(card);

        updateQuizCount();
        refreshIcons();

        return card;
    }

    function updateQuizCard(card, data) {
        const { title, difficulty, documentName, questionCount, timeLimit } = data;
        const courseDetails = getCourseDetails(data.course);

        applyCardData(card, courseDetails, data);

        const titleElement = card.querySelector(".quiz-card-content h2");
        const courseElement = card.querySelector(".quiz-course");
        const difficultyElement = card.querySelector(".difficulty");
        const questionElement = card.querySelector(".quiz-question-count");
        const timeElement = card.querySelector(".quiz-time-limit");
        const documentElement = card.querySelector(".quiz-document-name");

        if (titleElement) titleElement.textContent = title;

        if (courseElement) {
            courseElement.textContent = courseDetails.code;
            courseElement.className = `quiz-course ${courseDetails.className}`;
        }

        if (difficultyElement) {
            difficultyElement.textContent =
                difficulty.charAt(0).toUpperCase() + difficulty.slice(1);
            difficultyElement.className = `difficulty ${difficulty}`;
        }

        if (questionElement) {
            questionElement.innerHTML = `
                <i data-lucide="list-checks"></i>
                ${escapeHTML(questionCount)} questions
            `;
        }

        if (timeElement) {
            timeElement.innerHTML = `
                <i data-lucide="clock"></i>
                ${escapeHTML(timeLimit)}
            `;
        }

        if (documentElement) {
            documentElement.innerHTML = `
                <i data-lucide="file-text"></i>
                ${escapeHTML(documentName)}
            `;
        }

        refreshIcons();
    }

    /* ==========================================
       ROW ACTIONS
    ========================================== */

    function renameQuiz(card) {
        const currentTitle = card.dataset.quizTitle || "";

        const newTitle = window.prompt("Enter the new quiz title:", currentTitle);

        if (newTitle === null) {
            return;
        }

        const cleanTitle = newTitle.trim();

        if (!cleanTitle) {
            showToast("Invalid title", "Quiz title cannot be empty.");
            return;
        }

        card.dataset.quizTitle = cleanTitle;

        const heading = card.querySelector(".quiz-card-content h2");
        if (heading) {
            heading.textContent = cleanTitle;
        }

        showToast("Quiz renamed", `"${cleanTitle}" was renamed successfully.`);

        filterQuizzes();
    }

    function duplicateQuiz(card) {
        createQuizCard({
            title: `${card.dataset.quizTitle || "Quiz"} Copy`,
            course: card.dataset.quizCourse || "software",
            documentName: card.dataset.quizDocument || "Study Document",
            difficulty: card.dataset.quizDifficulty || "medium",
            questionCount: card.dataset.questionCount || "10",
            timeLimit: card.dataset.timeLimit || "15 minutes"
        });

        showToast("Quiz duplicated", "A quiz copy was created successfully.");

        filterQuizzes();
    }

    function deleteQuiz(card) {
        const title = card.dataset.quizTitle || "this quiz";

        const removeQuiz = () => {
            card.remove();
            updateQuizCount();

            showToast("Quiz deleted", `"${title}" was removed successfully.`);
        };

        if (typeof window.openCrudConfirm === "function") {
            window.openCrudConfirm({
                titleText: "Delete this quiz?",
                messageText: `Are you sure you want to delete "${title}"?`,
                buttonText: "Delete quiz",
                callback: removeQuiz
            });
        } else if (window.confirm(`Delete "${title}"?`)) {
            removeQuiz();
        }
    }

    function updateQuizCount() {
        if (availableQuizCount && quizList) {
            availableQuizCount.textContent =
                quizList.querySelectorAll(".quiz-card").length;
        }
    }

    /* ==========================================
       SEARCH + FILTER
    ========================================== */

    function filterQuizzes() {
        if (!quizList) return;

        const searchValue = (quizSearch?.value || "").trim().toLowerCase();
        const selectedCourse = courseFilter?.value || "all";
        const selectedDifficulty = difficultyFilter?.value || "all";

        quizList.querySelectorAll(".quiz-card").forEach((card) => {
            const title = (card.dataset.quizTitle || "").toLowerCase();
            const course = card.dataset.quizCourse || "";
            const difficulty = card.dataset.quizDifficulty || "";

            const matchesSearch = title.includes(searchValue);
            const matchesCourse = selectedCourse === "all" || selectedCourse === course;
            const matchesDifficulty = selectedDifficulty === "all" || selectedDifficulty === difficulty;

            card.style.display =
                matchesSearch && matchesCourse && matchesDifficulty ? "" : "none";
        });
    }

    /* ==========================================
       EVENT WIRING
    ========================================== */

    openQuizModalButton?.addEventListener("click", () => openQuizModal());
    closeQuizModalButton?.addEventListener("click", closeQuizModal);
    cancelQuizModalButton?.addEventListener("click", closeQuizModal);
    quizModalOverlay?.addEventListener("click", closeQuizModal);

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeQuizModal();
        }
    });

    quizGeneratorForm?.addEventListener("submit", (event) => {
        event.preventDefault();

        const title = quizTitleInput?.value.trim();
        const course = quizCourseInput?.value;
        const documentName = quizDocumentInput?.value;
        const difficulty = quizDifficultyInput?.value;
        const questionCount = questionCountInput?.value;
        const timeLimit = timeLimitInput?.value;

        if (!title || !course || !documentName || !difficulty || !questionCount || !timeLimit) {
            showToast("Missing information", "Complete all quiz fields.");
            return;
        }

        const quizData = {
            title,
            course,
            documentName,
            difficulty,
            questionCount,
            timeLimit
        };

        if (editingCard) {
            updateQuizCard(editingCard, quizData);
            showToast("Quiz updated", `"${title}" was updated successfully.`);
        } else {
            const newCard = createQuizCard(quizData);

            if (!newCard) {
                // createQuizCard already logged the reason to the console.
                showToast(
                    "Could not create quiz",
                    "Something went wrong while adding the quiz. Check the console for details."
                );
                return;
            }

            showToast("Quiz created", `"${title}" was added successfully.`);
        }

        closeQuizModal();
        filterQuizzes();
    });

    quizSearch?.addEventListener("input", filterQuizzes);
    courseFilter?.addEventListener("change", filterQuizzes);
    difficultyFilter?.addEventListener("change", filterQuizzes);

    // Single delegated listener handles every card action, including
    // ones created dynamically after page load.
    document.addEventListener("click", (event) => {
        const action = event.target.closest(
            ".edit-quiz-action, " +
            ".rename-quiz-action, " +
            ".duplicate-quiz-action, " +
            ".delete-quiz-action, " +
            ".start-quiz-button, " +
            ".review-quiz-button"
        );

        if (!action) {
            return;
        }

        const card = action.closest(".quiz-card");
        if (!card) {
            return;
        }

        if (action.classList.contains("edit-quiz-action")) {
            openQuizModal(card);
            return;
        }

        if (action.classList.contains("rename-quiz-action")) {
            renameQuiz(card);
            return;
        }

        if (action.classList.contains("duplicate-quiz-action")) {
            duplicateQuiz(card);
            return;
        }

        if (action.classList.contains("delete-quiz-action")) {
            deleteQuiz(card);
            return;
        }

        if (action.classList.contains("start-quiz-button")) {
            showToast("Quiz started", `"${card.dataset.quizTitle}" is ready to begin.`);
            return;
        }

        if (action.classList.contains("review-quiz-button")) {
            showToast("Quiz review", `Reviewing "${card.dataset.quizTitle}".`);
        }
    });

    document.getElementById("continueChallengeButton")?.addEventListener("click", () => {
        showToast("Daily challenge", "Choose a quiz to continue your challenge.");
    });

    document.getElementById("viewAllResultsButton")?.addEventListener("click", () => {
        showToast("Recent results", "Showing your recent quiz results.");
    });

    /* ==========================================
       INIT
    ========================================== */

    updateQuizCount();
    filterQuizzes();
    refreshIcons();
});