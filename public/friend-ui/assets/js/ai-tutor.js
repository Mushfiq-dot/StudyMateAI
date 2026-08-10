document.addEventListener("DOMContentLoaded", () => {
    const chatForm = document.getElementById("chatForm");
    const chatInput = document.getElementById("chatInput");
    const chatMessages = document.getElementById("chatMessages");

    const newChatButton =
        document.getElementById("newChatButton");

    const conversationList =
        document.getElementById("conversationList");

    const conversationSearch =
        document.getElementById("conversationSearch");

    const sourceCourseSelect =
        document.getElementById("sourceCourseSelect");

    const currentSourceTitle =
        document.getElementById("currentSourceTitle");

    const clearChatButton =
        document.getElementById("clearChatButton");

    const changeSourceButton =
        document.getElementById("changeSourceButton");

    const attachFileButton =
        document.getElementById("attachFileButton");

    const suggestedPrompts =
        document.getElementById("suggestedPrompts");

    const conversationMessages = new Map();

    let activeConversation =
        document.querySelector(".conversation-row.active");

    function showToast(title, message) {
        window.showCrudToast?.(title, message);
    }

    function refreshIcons() {
        window.lucide?.createIcons();
    }

    function escapeHTML(value) {
        return String(value)
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;")
            .replaceAll("'", "&#039;");
    }

    function scrollToBottom() {
        if (!chatMessages) {
            return;
        }

        chatMessages.scrollTop =
            chatMessages.scrollHeight;
    }

    function saveCurrentConversationMessages() {
        if (
            !activeConversation ||
            !chatMessages
        ) {
            return;
        }

        conversationMessages.set(
            activeConversation,
            chatMessages.innerHTML
        );
    }

    function createWelcomeMessage(row) {
        const sourceTitle =
            row?.dataset.sourceTitle ||
            "your selected document";

        return `
            <article
                class="message ai-message"
                data-message-type="ai"
            >
                <span class="message-avatar ai-avatar">
                    S
                </span>

                <div class="message-bubble">
                    <span class="message-author">
                        StudyMate Tutor
                    </span>

                    <p>
                        Hello! Ask me anything about
                        ${escapeHTML(sourceTitle)}.
                    </p>

                    <div class="message-actions">
                        <button
                            type="button"
                            class="copy-answer-action"
                            aria-label="Copy answer"
                        >
                            <i data-lucide="copy"></i>
                        </button>

                        <button
                            type="button"
                            class="edit-answer-action"
                            aria-label="Edit answer"
                        >
                            <i data-lucide="pencil"></i>
                        </button>

                        <button
                            type="button"
                            class="delete-message-action"
                            aria-label="Delete answer"
                        >
                            <i data-lucide="trash-2"></i>
                        </button>
                    </div>
                </div>
            </article>
        `;
    }

    function loadConversationMessages(row) {
        if (!chatMessages || !row) {
            return;
        }

        const savedMessages =
            conversationMessages.get(row);

        if (savedMessages !== undefined) {
            chatMessages.innerHTML =
                savedMessages;
        } else {
            chatMessages.innerHTML =
                createWelcomeMessage(row);

            conversationMessages.set(
                row,
                chatMessages.innerHTML
            );
        }

        refreshIcons();
        scrollToBottom();
    }

    function addUserMessage(message) {
        if (!chatMessages) {
            return null;
        }

        const article =
            document.createElement("article");

        article.className =
            "message user-message";

        article.dataset.messageType =
            "user";

        article.innerHTML = `
            <div class="message-bubble">
                <span class="message-author">
                    You
                </span>

                <p>${escapeHTML(message)}</p>

                <div class="message-actions">
                    <button
                        type="button"
                        class="edit-message-action"
                        aria-label="Edit message"
                    >
                        <i data-lucide="pencil"></i>
                    </button>

                    <button
                        type="button"
                        class="delete-message-action"
                        aria-label="Delete message"
                    >
                        <i data-lucide="trash-2"></i>
                    </button>
                </div>
            </div>

            <span class="message-avatar user-avatar">
                R
            </span>
        `;

        chatMessages.appendChild(article);

        refreshIcons();
        saveCurrentConversationMessages();

        return article;
    }

    function addTypingMessage() {
        if (!chatMessages) {
            return null;
        }

        const article =
            document.createElement("article");

        article.className =
            "message ai-message typing-message";

        article.innerHTML = `
            <span class="message-avatar ai-avatar">
                S
            </span>

            <div class="message-bubble">
                <span class="message-author">
                    StudyMate Tutor
                </span>

                <p class="typing-text">
                    Thinking<span>.</span><span>.</span><span>.</span>
                </p>
            </div>
        `;

        chatMessages.appendChild(article);

        return article;
    }

    function addDemoAnswer(question) {
        if (!chatMessages) {
            return null;
        }

        const article =
            document.createElement("article");

        article.className =
            "message ai-message";

        article.dataset.messageType =
            "ai";

        article.innerHTML = `
            <span class="message-avatar ai-avatar">
                S
            </span>

            <div class="message-bubble">
                <span class="message-author">
                    StudyMate Tutor
                </span>

                <p>
                    Here is a simple explanation for:
                    “${escapeHTML(question)}”
                </p>

                <div class="answer-note">
                    <i data-lucide="lightbulb"></i>

                    <span>
                        This is a frontend-only demo response.
                        Your backend can later replace it with a
                        real AI-generated answer based on the
                        selected document.
                    </span>
                </div>

                <div class="message-actions">
                    <button
                        type="button"
                        class="copy-answer-action"
                        aria-label="Copy answer"
                    >
                        <i data-lucide="copy"></i>
                    </button>

                    <button
                        type="button"
                        class="edit-answer-action"
                        aria-label="Edit answer"
                    >
                        <i data-lucide="pencil"></i>
                    </button>

                    <button
                        type="button"
                        class="delete-message-action"
                        aria-label="Delete answer"
                    >
                        <i data-lucide="trash-2"></i>
                    </button>
                </div>
            </div>
        `;

        chatMessages.appendChild(article);

        refreshIcons();
        saveCurrentConversationMessages();

        return article;
    }

    function submitQuestion(question) {
        const cleanQuestion =
            String(question).trim();

        if (!cleanQuestion) {
            return;
        }

        if (!activeConversation) {
            showToast(
                "No conversation selected",
                "Create or select a conversation first."
            );

            return;
        }

        addUserMessage(cleanQuestion);

        if (chatInput) {
            chatInput.value = "";
            chatInput.style.height = "auto";
        }

        scrollToBottom();

        const typingMessage =
            addTypingMessage();

        scrollToBottom();

        window.setTimeout(() => {
            typingMessage?.remove();

            addDemoAnswer(cleanQuestion);
            saveCurrentConversationMessages();
            scrollToBottom();
        }, 900);
    }

    function activateConversation(row) {
        if (!row) {
            return;
        }

        saveCurrentConversationMessages();

        document
            .querySelectorAll(
                ".conversation-row.active"
            )
            .forEach((item) => {
                item.classList.remove("active");

                item
                    .querySelector(
                        ".conversation-item"
                    )
                    ?.classList.remove("active");
            });

        row.classList.add("active");

        row
            .querySelector(".conversation-item")
            ?.classList.add("active");

        activeConversation = row;

        if (sourceCourseSelect) {
            sourceCourseSelect.value =
                row.dataset.conversationCourse ||
                sourceCourseSelect.value;
        }

        if (currentSourceTitle) {
            currentSourceTitle.textContent =
                row.dataset.sourceTitle ||
                "Study Document";
        }

        loadConversationMessages(row);
    }

    function createConversation() {
        const title =
            window.prompt(
                "Enter a conversation title:",
                "New study conversation"
            );

        if (!title?.trim()) {
            return;
        }

        const cleanTitle =
            title.trim();

        const course =
            sourceCourseSelect?.value ||
            "Software Engineering";

        const sourceTitle =
            course === "Calculus"
                ? "Calculus Week 5 Notes"
                : "Software Testing Notes";

        const row =
            document.createElement("div");

        row.className =
            "conversation-row";

        row.dataset.conversationTitle =
            cleanTitle;

        row.dataset.conversationCourse =
            course;

        row.dataset.sourceTitle =
            sourceTitle;

        row.innerHTML = `
            <button
                type="button"
                class="conversation-item"
            >
                <span class="conversation-icon">
                    <i data-lucide="message-square"></i>
                </span>

                <span class="conversation-copy">
                    <strong>
                        ${escapeHTML(cleanTitle)}
                    </strong>

                    <small>
                        ${escapeHTML(course)}
                    </small>
                </span>
            </button>

            <div class="crud-action-wrap">
                <button
                    type="button"
                    class="crud-action-trigger"
                    aria-label="Conversation actions"
                >
                    <i data-lucide="ellipsis"></i>
                </button>

                <div class="crud-action-menu">
                    <button
                        type="button"
                        class="rename-conversation-action"
                    >
                        <i data-lucide="type"></i>
                        Rename
                    </button>

                    <button
                        type="button"
                        class="delete-conversation-action danger"
                    >
                        <i data-lucide="trash-2"></i>
                        Delete
                    </button>
                </div>
            </div>
        `;

        conversationList?.prepend(row);

        conversationMessages.set(
            row,
            createWelcomeMessage(row)
        );

        refreshIcons();
        activateConversation(row);

        showToast(
            "Conversation created",
            `"${cleanTitle}" was created successfully.`
        );
    }

    function renameConversation(row) {
        const oldTitle =
            row.dataset.conversationTitle ||
            "";

        const newTitle =
            window.prompt(
                "Enter the new conversation title:",
                oldTitle
            );

        if (newTitle === null) {
            return;
        }

        const cleanTitle =
            newTitle.trim();

        if (!cleanTitle) {
            showToast(
                "Invalid title",
                "Conversation title cannot be empty."
            );

            return;
        }

        row.dataset.conversationTitle =
            cleanTitle;

        const heading =
            row.querySelector(
                ".conversation-copy strong"
            );

        if (heading) {
            heading.textContent =
                cleanTitle;
        }

        showToast(
            "Conversation renamed",
            `"${cleanTitle}" was renamed successfully.`
        );

        filterConversations();
    }

    function deleteConversation(row) {
        const title =
            row.dataset.conversationTitle ||
            "this conversation";

        const removeConversation = () => {
            const wasActive =
                row === activeConversation;

            conversationMessages.delete(row);
            row.remove();

            if (wasActive) {
                const nextRow =
                    document.querySelector(
                        ".conversation-row"
                    );

                activeConversation = null;

                if (nextRow) {
                    activateConversation(nextRow);
                } else if (chatMessages) {
                    chatMessages.innerHTML = "";

                    if (currentSourceTitle) {
                        currentSourceTitle.textContent =
                            "No conversation selected";
                    }
                }
            }

            showToast(
                "Conversation deleted",
                `"${title}" was removed successfully.`
            );
        };

        if (window.openCrudConfirm) {
            window.openCrudConfirm({
                titleText:
                    "Delete this conversation?",
                messageText:
                    `Are you sure you want to delete "${title}"?`,
                buttonText:
                    "Delete conversation",
                callback:
                    removeConversation
            });

            return;
        }

        if (
            window.confirm(
                `Delete "${title}"?`
            )
        ) {
            removeConversation();
        }
    }

    function editMessage(article) {
        const paragraph =
            article.querySelector(
                ".message-bubble p"
            );

        if (!paragraph) {
            return;
        }

        const currentText =
            paragraph.textContent.trim();

        const newText =
            window.prompt(
                "Edit message:",
                currentText
            );

        if (newText === null) {
            return;
        }

        const cleanText =
            newText.trim();

        if (!cleanText) {
            showToast(
                "Invalid message",
                "Message cannot be empty."
            );

            return;
        }

        paragraph.textContent =
            cleanText;

        saveCurrentConversationMessages();

        showToast(
            "Message updated",
            "The message was edited successfully."
        );
    }

    function deleteMessage(article) {
        const removeMessage = () => {
            article.remove();
            saveCurrentConversationMessages();

            showToast(
                "Message deleted",
                "The message was removed successfully."
            );
        };

        if (window.openCrudConfirm) {
            window.openCrudConfirm({
                titleText:
                    "Delete this message?",
                messageText:
                    "This action cannot be undone.",
                buttonText:
                    "Delete message",
                callback:
                    removeMessage
            });

            return;
        }

        if (
            window.confirm(
                "Delete this message?"
            )
        ) {
            removeMessage();
        }
    }

    function copyAnswer(article) {
        const paragraph =
            article.querySelector(
                ".message-bubble p"
            );

        const text =
            paragraph?.textContent.trim();

        if (!text) {
            return;
        }

        if (!navigator.clipboard) {
            showToast(
                "Copy unavailable",
                "Clipboard access is unavailable."
            );

            return;
        }

        navigator.clipboard
            .writeText(text)
            .then(() => {
                showToast(
                    "Answer copied",
                    "The answer was copied to your clipboard."
                );
            })
            .catch(() => {
                showToast(
                    "Copy unavailable",
                    "Your browser could not copy the answer."
                );
            });
    }

    function clearChat() {
        if (!activeConversation) {
            return;
        }

        const clearMessages = () => {
            if (chatMessages) {
                chatMessages.innerHTML =
                    createWelcomeMessage(
                        activeConversation
                    );
            }

            saveCurrentConversationMessages();
            refreshIcons();

            showToast(
                "Chat cleared",
                "The conversation was cleared successfully."
            );
        };

        if (window.openCrudConfirm) {
            window.openCrudConfirm({
                titleText:
                    "Clear this chat?",
                messageText:
                    "All messages in this conversation will be removed.",
                buttonText:
                    "Clear chat",
                callback:
                    clearMessages
            });

            return;
        }

        if (
            window.confirm(
                "Clear this chat?"
            )
        ) {
            clearMessages();
        }
    }

    function filterConversations() {
        const query =
            conversationSearch?.value
                .trim()
                .toLowerCase() ||
            "";

        document
            .querySelectorAll(
                ".conversation-row"
            )
            .forEach((row) => {
                const title =
                    row.dataset.conversationTitle
                        ?.toLowerCase() ||
                    "";

                const course =
                    row.dataset.conversationCourse
                        ?.toLowerCase() ||
                    "";

                const matches =
                    title.includes(query) ||
                    course.includes(query);

                row.style.display =
                    matches ? "" : "none";
            });
    }

    chatForm?.addEventListener(
        "submit",
        (event) => {
            event.preventDefault();

            submitQuestion(
                chatInput?.value || ""
            );
        }
    );

    chatInput?.addEventListener(
        "keydown",
        (event) => {
            if (
                event.key === "Enter" &&
                !event.shiftKey
            ) {
                event.preventDefault();
                chatForm?.requestSubmit();
            }
        }
    );

    chatInput?.addEventListener(
        "input",
        () => {
            chatInput.style.height =
                "auto";

            chatInput.style.height =
                `${Math.min(
                    chatInput.scrollHeight,
                    140
                )}px`;
        }
    );

    newChatButton?.addEventListener(
        "click",
        createConversation
    );

    conversationSearch?.addEventListener(
        "input",
        filterConversations
    );

    clearChatButton?.addEventListener(
        "click",
        clearChat
    );

    sourceCourseSelect?.addEventListener(
        "change",
        () => {
            const course =
                sourceCourseSelect.value;

            const sourceTitle =
                course === "Calculus"
                    ? "Calculus Week 5 Notes"
                    : "Software Testing Notes";

            if (currentSourceTitle) {
                currentSourceTitle.textContent =
                    sourceTitle;
            }

            if (activeConversation) {
                activeConversation.dataset
                    .conversationCourse =
                    course;

                activeConversation.dataset
                    .sourceTitle =
                    sourceTitle;

                const courseLabel =
                    activeConversation.querySelector(
                        ".conversation-copy small"
                    );

                if (courseLabel) {
                    courseLabel.textContent =
                        course;
                }

                saveCurrentConversationMessages();
            }

            showToast(
                "Course changed",
                `Current course changed to ${course}.`
            );
        }
    );

    changeSourceButton?.addEventListener(
        "click",
        () => {
            showToast(
                "Change source",
                "Choose a course from the source selector."
            );
        }
    );

    attachFileButton?.addEventListener(
        "click",
        () => {
            showToast(
                "Attachment unavailable",
                "File attachments require backend integration."
            );
        }
    );

    suggestedPrompts?.addEventListener(
        "click",
        (event) => {
            const button =
                event.target.closest("button");

            if (!button) {
                return;
            }

            const prompt =
                button.dataset.prompt ||
                button.textContent.trim();

            submitQuestion(prompt);
        }
    );

    document.addEventListener(
        "click",
        (event) => {
            const renameButton =
                event.target.closest(
                    ".rename-conversation-action"
                );

            const deleteConversationButton =
                event.target.closest(
                    ".delete-conversation-action"
                );

            const conversationButton =
                event.target.closest(
                    ".conversation-item"
                );

            const editMessageButton =
                event.target.closest(
                    ".edit-message-action, " +
                    ".edit-answer-action"
                );

            const deleteMessageButton =
                event.target.closest(
                    ".delete-message-action"
                );

            const copyButton =
                event.target.closest(
                    ".copy-answer-action"
                );

            if (renameButton) {
                const row =
                    renameButton.closest(
                        ".conversation-row"
                    );

                if (row) {
                    renameConversation(row);
                }

                return;
            }

            if (deleteConversationButton) {
                const row =
                    deleteConversationButton.closest(
                        ".conversation-row"
                    );

                if (row) {
                    deleteConversation(row);
                }

                return;
            }

            if (conversationButton) {
                const row =
                    conversationButton.closest(
                        ".conversation-row"
                    );

                if (row) {
                    activateConversation(row);
                }

                return;
            }

            if (editMessageButton) {
                const article =
                    editMessageButton.closest(
                        ".message"
                    );

                if (article) {
                    editMessage(article);
                }

                return;
            }

            if (deleteMessageButton) {
                const article =
                    deleteMessageButton.closest(
                        ".message"
                    );

                if (article) {
                    deleteMessage(article);
                }

                return;
            }

            if (copyButton) {
                const article =
                    copyButton.closest(
                        ".message"
                    );

                if (article) {
                    copyAnswer(article);
                }
            }
        }
    );

    document
        .querySelectorAll(".conversation-row")
        .forEach((row) => {
            if (row === activeConversation) {
                conversationMessages.set(
                    row,
                    chatMessages?.innerHTML || ""
                );
            } else {
                conversationMessages.set(
                    row,
                    createWelcomeMessage(row)
                );
            }
        });

    if (activeConversation) {
        activateConversation(
            activeConversation
        );
    }

    refreshIcons();
});