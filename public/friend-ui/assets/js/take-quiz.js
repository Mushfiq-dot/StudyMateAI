document.addEventListener("DOMContentLoaded", () => {

    const questions = window.quizData || [];

    const questionText =
        document.getElementById("quizQuestionText");

    const questionNumber =
        document.getElementById("quizQuestionNumber");

    const questionCounter =
        document.getElementById("quizQuestionCounter");

    const optionsContainer =
        document.getElementById("quizOptions");

    const previousButton =
        document.getElementById("previousQuestionButton");

    const nextButton =
        document.getElementById("nextQuestionButton");

    const submitButton =
        document.getElementById("submitQuizButton");

    const questionMap =
        document.getElementById("quizQuestionMap");

    const progressBar =
        document.getElementById("quizProgressBar");

    const progressText =
        document.getElementById("quizProgressText");

    const timerElement =
        document.getElementById("quizTimer");

    const resultModal =
        document.getElementById("quizResultModal");

    const finalScore =
        document.getElementById("quizFinalScore");

    const finalCopy =
        document.getElementById("quizFinalCopy");

    const restartButton =
        document.getElementById("restartQuizButton");

    let currentQuestion = 0;

    let answers =
        new Array(questions.length).fill(null);

    let secondsRemaining =
        18 * 60;

    let timerInterval = null;

    function refreshIcons() {
        window.lucide?.createIcons();
    }

    function getLetter(index) {
        return String.fromCharCode(65 + index);
    }

    function renderQuestion() {

        const question =
            questions[currentQuestion];

        if (!question) {
            return;
        }

        questionText.textContent =
            question.question;

        questionNumber.textContent =
            `Question ${currentQuestion + 1}`;

        questionCounter.textContent =
            `${currentQuestion + 1} / ${questions.length}`;

        optionsContainer.innerHTML = "";

        question.options.forEach(
            (option, index) => {

                const button =
                    document.createElement("button");

                button.type =
                    "button";

                button.className =
                    "quiz-option";

                button.dataset.optionIndex =
                    index;

                if (
                    answers[currentQuestion] ===
                    index
                ) {
                    button.classList.add(
                        "selected"
                    );
                }

                button.innerHTML = `
                    <span class="quiz-option-letter">
                        ${getLetter(index)}
                    </span>

                    <span></span>
                `;

                button.querySelector(
                    "span:last-child"
                ).textContent = option;

                button.addEventListener(
                    "click",
                    () => {

                        answers[currentQuestion] =
                            index;

                        renderQuestion();

                        updateQuestionMap();

                    }
                );

                optionsContainer.appendChild(
                    button
                );
            }
        );

        previousButton.disabled =
            currentQuestion === 0;

        if (
            currentQuestion ===
            questions.length - 1
        ) {

            nextButton.innerHTML = `
                Finish
                <i data-lucide="check"></i>
            `;

        } else {

            nextButton.innerHTML = `
                Next question
                <i data-lucide="arrow-right"></i>
            `;
        }

        updateProgress();
        updateQuestionMap();
        refreshIcons();
    }

    function updateProgress() {

        const percentage =
            Math.round(
                ((currentQuestion + 1) /
                    questions.length) *
                    100
            );

        progressBar.style.width =
            `${percentage}%`;

        progressText.textContent =
            `${percentage}%`;
    }

    function updateQuestionMap() {

        const buttons =
            questionMap.querySelectorAll(
                ".quiz-map-button"
            );

        buttons.forEach(
            (button, index) => {

                button.classList.remove(
                    "active",
                    "answered"
                );

                if (
                    index === currentQuestion
                ) {
                    button.classList.add(
                        "active"
                    );
                }

                if (
                    answers[index] !== null
                ) {
                    button.classList.add(
                        "answered"
                    );
                }
            }
        );
    }

    function goToQuestion(index) {

        if (
            index < 0 ||
            index >= questions.length
        ) {
            return;
        }

        currentQuestion =
            index;

        renderQuestion();
    }

    function nextQuestion() {

        if (
            currentQuestion <
            questions.length - 1
        ) {

            currentQuestion++;

            renderQuestion();

            return;
        }

        submitQuiz();
    }

    function previousQuestion() {

        if (
            currentQuestion > 0
        ) {

            currentQuestion--;

            renderQuestion();
        }
    }

    function calculateScore() {

        let correct = 0;

        questions.forEach(
            (question, index) => {

                if (
                    answers[index] ===
                    question.answer
                ) {
                    correct++;
                }
            }
        );

        return correct;
    }

    function submitQuiz() {

        const unanswered =
            answers.filter(
                answer =>
                    answer === null
            ).length;

        if (unanswered > 0) {

            const confirmed =
                window.confirm(
                    `You still have ${unanswered} unanswered question(s). Submit anyway?`
                );

            if (!confirmed) {
                return;
            }
        }

        stopTimer();

        const correct =
            calculateScore();

        const percentage =
            Math.round(
                (correct /
                    questions.length) *
                    100
            );

        finalScore.textContent =
            `${percentage}%`;

        finalCopy.textContent =
            `${correct} out of ${questions.length} correct`;

        resultModal.classList.add(
            "is-open"
        );

        document.body.classList.add(
            "quiz-result-open"
        );

        refreshIcons();
    }

    function restartQuiz() {

        answers =
            new Array(
                questions.length
            ).fill(null);

        currentQuestion = 0;

        secondsRemaining =
            18 * 60;

        resultModal.classList.remove(
            "is-open"
        );

        document.body.classList.remove(
            "quiz-result-open"
        );

        renderQuestion();

        startTimer();
    }

    function updateTimerDisplay() {

        const minutes =
            Math.floor(
                secondsRemaining / 60
            );

        const seconds =
            secondsRemaining % 60;

        timerElement.textContent =
            `${String(minutes).padStart(
                2,
                "0"
            )}:${String(seconds).padStart(
                2,
                "0"
            )}`;
    }

    function startTimer() {

        stopTimer();

        updateTimerDisplay();

        timerInterval =
            window.setInterval(() => {

                secondsRemaining--;

                if (
                    secondsRemaining <= 0
                ) {

                    secondsRemaining = 0;

                    updateTimerDisplay();

                    stopTimer();

                    submitQuiz();

                    return;
                }

                updateTimerDisplay();

            }, 1000);
    }

    function stopTimer() {

        if (timerInterval) {

            clearInterval(
                timerInterval
            );

            timerInterval = null;
        }
    }

    previousButton?.addEventListener(
        "click",
        previousQuestion
    );

    nextButton?.addEventListener(
        "click",
        nextQuestion
    );

    submitButton?.addEventListener(
        "click",
        submitQuiz
    );

    restartButton?.addEventListener(
        "click",
        restartQuiz
    );

    questionMap?.addEventListener(
        "click",
        event => {

            const button =
                event.target.closest(
                    ".quiz-map-button"
                );

            if (!button) {
                return;
            }

            const index =
                Number(
                    button.dataset
                        .questionIndex
                );

            goToQuestion(index);
        }
    );

    renderQuestion();
    startTimer();
    refreshIcons();
});