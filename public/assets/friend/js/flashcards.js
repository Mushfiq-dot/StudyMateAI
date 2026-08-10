document.addEventListener("DOMContentLoaded", () => {
    const flashcard = document.getElementById("flashcard");

    const openModalButton =
        document.getElementById("openFlashcardModal");

    const modal =
        document.getElementById("flashcardModal");

    const modalOverlay =
        document.getElementById("flashcardModalOverlay");

    const closeModalButton =
        document.getElementById("closeFlashcardModal");

    const cancelModalButton =
        document.getElementById("cancelFlashcardModal");

    const form =
        document.getElementById("flashcardForm");

    const modalTitle =
        document.getElementById("flashcardModalTitle");

    const modalDescription =
        document.getElementById("flashcardModalDescription");

    const submitText =
        document.getElementById("flashcardSubmitText");

    const deckInput =
        document.getElementById("flashcardDeck");

    const difficultyInput =
        document.getElementById("flashcardDifficulty");

    const questionInput =
        document.getElementById("flashcardQuestionInput");

    const answerInput =
        document.getElementById("flashcardAnswerInput");

    const questionText =
        document.getElementById("flashcardQuestion");

    const answerText =
        document.getElementById("flashcardAnswer");

    const frontDifficulty =
        document.getElementById("frontDifficulty");

    const backDifficulty =
        document.getElementById("backDifficulty");

    const activeDeckLabel =
        document.getElementById("activeDeckLabel");

    const activeDeckTitle =
        document.getElementById("activeDeckTitle");

    const positionText =
        document.getElementById("flashcardPosition");

    const percentageText =
        document.getElementById("flashcardPercentage");

    const progressBar =
        document.getElementById("flashcardProgressBar");

    const previousButton =
        document.getElementById("previousCardButton");

    const nextButton =
        document.getElementById("nextCardButton");

    const shuffleButton =
        document.getElementById("shuffleCardsButton");

    const restartButton =
        document.getElementById("restartCardsButton");

    const createDeckButton =
        document.getElementById("createDeckButton");

    const deckList =
        document.getElementById("deckList");

    const searchInput =
        document.getElementById("flashcardSearch");

    const deckFilter =
        document.getElementById("deckFilter");

    const difficultyFilter =
        document.getElementById("difficultyFilter");

    const availableCardCount =
        document.getElementById("availableCardCount");

    const reviewedCardCount =
        document.getElementById("reviewedCardCount");

    let editingCard = false;
    let currentIndex = 0;
    let reviewedToday = 18;

    let cards = [
        {
            id: 1,
            deck: "Software Engineering",
            difficulty: "Medium",
            question:
                "What is the main purpose of the Observer pattern?",
            answer:
                "The Observer pattern creates a one-to-many dependency so observers are notified when the subject changes."
        },
        {
            id: 2,
            deck: "Software Engineering",
            difficulty: "Easy",
            question:
                "What is software architecture?",
            answer:
                "Software architecture describes the high-level structure, components, and relationships of a software system."
        },
        {
            id: 3,
            deck: "Calculus",
            difficulty: "Hard",
            question:
                "What does the derivative of a function represent?",
            answer:
                "The derivative represents the instantaneous rate of change or slope of the function."
        },
        {
            id: 4,
            deck: "Calculus",
            difficulty: "Medium",
            question:
                "What is an indefinite integral?",
            answer:
                "An indefinite integral represents a family of antiderivatives and includes a constant of integration."
        }
    ];

    let filteredCards = [...cards];

    function showToast(title, message) {
        window.showCrudToast?.(title, message);
    }

    function refreshIcons() {
        window.lucide?.createIcons();
    }

    function normalizeDifficulty(value) {
        return String(value).toLowerCase();
    }

    function updateDifficultyBadge(element, difficulty) {
        if (!element) {
            return;
        }

        element.textContent = difficulty;

        element.classList.remove(
            "easy",
            "medium",
            "hard"
        );

        element.classList.add(
            normalizeDifficulty(difficulty)
        );
    }

    function updateOverview() {
        if (availableCardCount) {
            availableCardCount.textContent =
                cards.length;
        }

        if (reviewedCardCount) {
            reviewedCardCount.textContent =
                reviewedToday;
        }
    }

    function renderCurrentCard() {
        if (!flashcard) {
            return;
        }

        flashcard.classList.remove("is-flipped");

        if (filteredCards.length === 0) {
            flashcard.dataset.cardId = "";
            flashcard.dataset.deck = "";
            flashcard.dataset.difficulty = "";
            flashcard.dataset.question = "";
            flashcard.dataset.answer = "";

            if (questionText) {
                questionText.textContent =
                    "No flashcards found.";
            }

            if (answerText) {
                answerText.textContent =
                    "Try changing the search or filter options.";
            }

            if (positionText) {
                positionText.textContent =
                    "Card 0 of 0";
            }

            if (percentageText) {
                percentageText.textContent =
                    "0%";
            }

            if (progressBar) {
                progressBar.style.width =
                    "0%";
            }

            return;
        }

        if (currentIndex >= filteredCards.length) {
            currentIndex = 0;
        }

        if (currentIndex < 0) {
            currentIndex =
                filteredCards.length - 1;
        }

        const card = filteredCards[currentIndex];

        flashcard.dataset.cardId = card.id;
        flashcard.dataset.deck = card.deck;
        flashcard.dataset.difficulty =
            card.difficulty;
        flashcard.dataset.question =
            card.question;
        flashcard.dataset.answer =
            card.answer;

        questionText.textContent =
            card.question;

        answerText.textContent =
            card.answer;

        updateDifficultyBadge(
            frontDifficulty,
            card.difficulty
        );

        updateDifficultyBadge(
            backDifficulty,
            card.difficulty
        );

        if (activeDeckLabel) {
            activeDeckLabel.textContent =
                card.deck;
        }

        if (activeDeckTitle) {
            activeDeckTitle.textContent =
                `${card.deck} flashcards`;
        }

        const currentPosition =
            currentIndex + 1;

        const percentage = Math.round(
            (currentPosition /
                filteredCards.length) *
                100
        );

        positionText.textContent =
            `Card ${currentPosition} of ${filteredCards.length}`;

        percentageText.textContent =
            `${percentage}%`;

        progressBar.style.width =
            `${percentage}%`;

        refreshIcons();
    }

    function filterCards() {
        const searchValue =
            searchInput?.value
                .trim()
                .toLowerCase() || "";

        const selectedDeck =
            deckFilter?.value || "all";

        const selectedDifficulty =
            difficultyFilter?.value || "all";

        filteredCards = cards.filter((card) => {
            const matchesSearch =
                card.question
                    .toLowerCase()
                    .includes(searchValue) ||
                card.answer
                    .toLowerCase()
                    .includes(searchValue);

            const matchesDeck =
                selectedDeck === "all" ||
                card.deck === selectedDeck;

            const matchesDifficulty =
                selectedDifficulty === "all" ||
                card.difficulty ===
                    selectedDifficulty;

            return (
                matchesSearch &&
                matchesDeck &&
                matchesDifficulty
            );
        });

        currentIndex = 0;
        renderCurrentCard();
    }

    function resetModal() {
        form?.reset();

        editingCard = false;

        if (modalTitle) {
            modalTitle.textContent =
                "Create a flashcard";
        }

        if (modalDescription) {
            modalDescription.textContent =
                "Add a question and answer to one of your decks.";
        }

        if (submitText) {
            submitText.textContent =
                "Save flashcard";
        }
    }

    function openModal(mode = "create") {
        resetModal();

        if (mode === "edit") {
            const card =
                filteredCards[currentIndex];

            if (!card) {
                return;
            }

            editingCard = true;

            modalTitle.textContent =
                "Edit flashcard";

            modalDescription.textContent =
                "Update the question, answer, deck, or difficulty.";

            submitText.textContent =
                "Update flashcard";

            deckInput.value =
                card.deck;

            difficultyInput.value =
                card.difficulty;

            questionInput.value =
                card.question;

            answerInput.value =
                card.answer;
        }

        modal?.classList.add("is-open");

        document.body.classList.add(
            "flashcard-modal-open"
        );
    }

    function closeModal() {
        modal?.classList.remove("is-open");

        document.body.classList.remove(
            "flashcard-modal-open"
        );

        resetModal();
    }

    function duplicateCurrentCard() {
        const card =
            filteredCards[currentIndex];

        if (!card) {
            return;
        }

        const copy = {
            id: Date.now(),
            deck: card.deck,
            difficulty: card.difficulty,
            question: `${card.question} Copy`,
            answer: card.answer
        };

        cards.push(copy);

        showToast(
            "Flashcard duplicated",
            "A copy was created successfully."
        );

        updateOverview();
        filterCards();
    }

    function deleteCurrentCard() {
        const card =
            filteredCards[currentIndex];

        if (!card) {
            return;
        }

        const removeCard = () => {
            cards = cards.filter(
                (item) => item.id !== card.id
            );

            showToast(
                "Flashcard deleted",
                "The flashcard was removed successfully."
            );

            updateOverview();
            filterCards();
        };

        if (window.openCrudConfirm) {
            window.openCrudConfirm({
                titleText:
                    "Delete this flashcard?",
                messageText:
                    "This action cannot be undone.",
                buttonText:
                    "Delete flashcard",
                callback: removeCard
            });
        } else if (
            window.confirm(
                "Delete this flashcard?"
            )
        ) {
            removeCard();
        }
    }

    function createDeck() {
        const deckName =
            window.prompt(
                "Enter the new deck name:"
            );

        if (!deckName?.trim()) {
            return;
        }

        const cleanName =
            deckName.trim();

        const alreadyExists =
            [...deckList.querySelectorAll(
                ".deck-row"
            )].some(
                (row) =>
                    row.dataset.deckName ===
                    cleanName
            );

        if (alreadyExists) {
            showToast(
                "Deck already exists",
                "Choose a different deck name."
            );

            return;
        }

        const row =
            document.createElement("div");

        row.className = "deck-row";
        row.dataset.deckName = cleanName;

        row.innerHTML = `
            <button
                type="button"
                class="deck-item"
            >
                <span class="deck-icon teal">
                    <i data-lucide="layers"></i>
                </span>

                <span>
                    <strong>${cleanName}</strong>
                    <small>0 cards</small>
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
        `;

        deckList?.appendChild(row);

        const modalOption =
            document.createElement("option");

        modalOption.value = cleanName;
        modalOption.textContent = cleanName;

        deckInput?.appendChild(modalOption);

        const filterOption =
            document.createElement("option");

        filterOption.value = cleanName;
        filterOption.textContent = cleanName;

        deckFilter?.appendChild(filterOption);

        refreshIcons();

        showToast(
            "Deck created",
            `"${cleanName}" was created successfully.`
        );
    }

    function renameDeck(row) {
        const oldName =
            row.dataset.deckName;

        const newName =
            window.prompt(
                "Enter the new deck name:",
                oldName
            );

        if (!newName?.trim()) {
            return;
        }

        const cleanName =
            newName.trim();

        row.dataset.deckName =
            cleanName;

        const heading =
            row.querySelector(
                ".deck-item strong"
            );

        if (heading) {
            heading.textContent =
                cleanName;
        }

        cards.forEach((card) => {
            if (card.deck === oldName) {
                card.deck = cleanName;
            }
        });

        [...deckInput.options].forEach(
            (option) => {
                if (option.value === oldName) {
                    option.value =
                        cleanName;
                    option.textContent =
                        cleanName;
                }
            }
        );

        [...deckFilter.options].forEach(
            (option) => {
                if (option.value === oldName) {
                    option.value =
                        cleanName;
                    option.textContent =
                        cleanName;
                }
            }
        );

        showToast(
            "Deck renamed",
            `"${oldName}" was renamed to "${cleanName}".`
        );

        filterCards();
    }

    function deleteDeck(row) {
        const deckName =
            row.dataset.deckName;

        const removeDeck = () => {
            row.remove();

            cards = cards.filter(
                (card) =>
                    card.deck !== deckName
            );

            [...deckInput.options].forEach(
                (option) => {
                    if (
                        option.value === deckName
                    ) {
                        option.remove();
                    }
                }
            );

            [...deckFilter.options].forEach(
                (option) => {
                    if (
                        option.value === deckName
                    ) {
                        option.remove();
                    }
                }
            );

            showToast(
                "Deck deleted",
                `"${deckName}" was removed.`
            );

            updateOverview();
            filterCards();
        };

        if (window.openCrudConfirm) {
            window.openCrudConfirm({
                titleText:
                    "Delete this deck?",
                messageText:
                    `All flashcards inside "${deckName}" will also be removed.`,
                buttonText:
                    "Delete deck",
                callback: removeDeck
            });
        } else if (
            window.confirm(
                `Delete "${deckName}"?`
            )
        ) {
            removeDeck();
        }
    }

    flashcard?.addEventListener(
        "click",
        () => {
            flashcard.classList.toggle(
                "is-flipped"
            );
        }
    );

    openModalButton?.addEventListener(
        "click",
        () => openModal("create")
    );

    closeModalButton?.addEventListener(
        "click",
        closeModal
    );

    cancelModalButton?.addEventListener(
        "click",
        closeModal
    );

    modalOverlay?.addEventListener(
        "click",
        closeModal
    );

    form?.addEventListener(
        "submit",
        (event) => {
            event.preventDefault();

            const deck =
                deckInput.value;

            const difficulty =
                difficultyInput.value;

            const question =
                questionInput.value.trim();

            const answer =
                answerInput.value.trim();

            if (
                !deck ||
                !difficulty ||
                !question ||
                !answer
            ) {
                showToast(
                    "Missing information",
                    "Complete all flashcard fields."
                );

                return;
            }

            if (editingCard) {
                const card =
                    filteredCards[currentIndex];

                if (!card) {
                    return;
                }

                card.deck = deck;
                card.difficulty =
                    difficulty;
                card.question =
                    question;
                card.answer =
                    answer;

                showToast(
                    "Flashcard updated",
                    "The flashcard was updated successfully."
                );
            } else {
                cards.push({
                    id: Date.now(),
                    deck,
                    difficulty,
                    question,
                    answer
                });

                showToast(
                    "Flashcard created",
                    "The flashcard was added successfully."
                );
            }

            closeModal();
            updateOverview();
            filterCards();
        }
    );

    previousButton?.addEventListener(
        "click",
        () => {
            if (
                filteredCards.length === 0
            ) {
                return;
            }

            currentIndex =
                (currentIndex - 1 +
                    filteredCards.length) %
                filteredCards.length;

            renderCurrentCard();
        }
    );

    nextButton?.addEventListener(
        "click",
        () => {
            if (
                filteredCards.length === 0
            ) {
                return;
            }

            currentIndex =
                (currentIndex + 1) %
                filteredCards.length;

            renderCurrentCard();
        }
    );

    shuffleButton?.addEventListener(
        "click",
        () => {
            filteredCards.sort(
                () => Math.random() - 0.5
            );

            currentIndex = 0;
            renderCurrentCard();

            showToast(
                "Cards shuffled",
                "The current flashcards were shuffled."
            );
        }
    );

    restartButton?.addEventListener(
        "click",
        () => {
            currentIndex = 0;
            renderCurrentCard();

            showToast(
                "Study restarted",
                "You are back at the first card."
            );
        }
    );

    createDeckButton?.addEventListener(
        "click",
        createDeck
    );

    searchInput?.addEventListener(
        "input",
        filterCards
    );

    deckFilter?.addEventListener(
        "change",
        filterCards
    );

    difficultyFilter?.addEventListener(
        "change",
        filterCards
    );

    document.addEventListener(
        "click",
        (event) => {
            const editCardButton =
                event.target.closest(
                    ".edit-flashcard-action"
                );

            const duplicateCardButton =
                event.target.closest(
                    ".duplicate-flashcard-action"
                );

            const deleteCardButton =
                event.target.closest(
                    ".delete-flashcard-action"
                );

            const renameDeckButton =
                event.target.closest(
                    ".rename-deck-action"
                );

            const deleteDeckButton =
                event.target.closest(
                    ".delete-deck-action"
                );

            const deckButton =
                event.target.closest(
                    ".deck-item"
                );

            const ratingButton =
                event.target.closest(
                    ".rating-button"
                );

            if (editCardButton) {
                openModal("edit");
                return;
            }

            if (duplicateCardButton) {
                duplicateCurrentCard();
                return;
            }

            if (deleteCardButton) {
                deleteCurrentCard();
                return;
            }

            if (renameDeckButton) {
                const row =
                    renameDeckButton.closest(
                        ".deck-row"
                    );

                if (row) {
                    renameDeck(row);
                }

                return;
            }

            if (deleteDeckButton) {
                const row =
                    deleteDeckButton.closest(
                        ".deck-row"
                    );

                if (row) {
                    deleteDeck(row);
                }

                return;
            }

            if (deckButton) {
                const row =
                    deckButton.closest(
                        ".deck-row"
                    );

                if (!row) {
                    return;
                }

                document
                    .querySelectorAll(
                        ".deck-item.active"
                    )
                    .forEach((item) =>
                        item.classList.remove(
                            "active"
                        )
                    );

                deckButton.classList.add(
                    "active"
                );

                if (deckFilter) {
                    deckFilter.value =
                        row.dataset.deckName;
                }

                filterCards();
                return;
            }

            if (ratingButton) {
                const rating =
                    ratingButton.dataset.rating;

                const card =
                    filteredCards[currentIndex];

                if (!card) {
                    return;
                }

                card.difficulty = rating;
                reviewedToday += 1;

                updateOverview();
                renderCurrentCard();

                showToast(
                    "Difficulty updated",
                    `Flashcard marked as ${rating}.`
                );
            }
        }
    );

    document.addEventListener(
        "keydown",
        (event) => {
            if (event.key === "Escape") {
                closeModal();
            }

            if (event.key === "ArrowRight") {
                nextButton?.click();
            }

            if (event.key === "ArrowLeft") {
                previousButton?.click();
            }
        }
    );

    updateOverview();
    filterCards();
    refreshIcons();
});