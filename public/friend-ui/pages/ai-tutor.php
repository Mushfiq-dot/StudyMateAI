<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>AI Tutor | StudyMate</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/ai-tutor.css?v=2">
    <link rel="stylesheet" href="../assets/css/crud.css?v=2">

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<div class="dashboard">

    <?php include("../components/dashboard-sidebar.php"); ?>

    <main class="main">

        <?php include("../components/dashboard-topbar.php"); ?>

        <section class="ai-tutor-layout">

            <!-- Conversation sidebar -->
            <aside class="conversation-panel">

                <div class="conversation-header">

                    <div>
                        <span class="page-label">
                            AI workspace
                        </span>

                        <h1>AI Tutor</h1>
                    </div>

                    <button
                        type="button"
                        class="new-chat-button"
                        id="newChatButton"
                    >
                        <i data-lucide="plus"></i>
                        New chat
                    </button>

                </div>

                <div class="conversation-search">

                    <i data-lucide="search"></i>

                    <input
                        type="search"
                        id="conversationSearch"
                        placeholder="Search conversations..."
                    >

                </div>

                <div
                    class="conversation-list"
                    id="conversationList"
                >

                    <!-- Conversation 1 -->
                    <div
                        class="conversation-row active"
                        data-conversation-title="Software testing methods"
                        data-conversation-course="Software Engineering"
                        data-source-title="Software Testing Notes"
                    >

                        <button
                            type="button"
                            class="conversation-item active"
                        >
                            <span class="conversation-icon">
                                <i data-lucide="message-square"></i>
                            </span>

                            <span class="conversation-copy">
                                <strong>
                                    Software testing methods
                                </strong>

                                <small>
                                    Software Engineering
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

                    </div>

                    <!-- Conversation 2 -->
                    <div
                        class="conversation-row"
                        data-conversation-title="Integration techniques"
                        data-conversation-course="Calculus"
                        data-source-title="Calculus Week 5 Notes"
                    >

                        <button
                            type="button"
                            class="conversation-item"
                        >
                            <span class="conversation-icon">
                                <i data-lucide="message-square"></i>
                            </span>

                            <span class="conversation-copy">
                                <strong>
                                    Integration techniques
                                </strong>

                                <small>
                                    Calculus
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

                    </div>

                </div>

            </aside>

            <!-- Chat workspace -->
            <section class="chat-panel">

                <header class="chat-header">

                    <div>
                        <span class="chat-label">
                            Current source
                        </span>

                        <h2 id="currentSourceTitle">
                            Software Testing Notes
                        </h2>

                        <p id="currentSourceDescription">
                            Ask questions based on your uploaded document.
                        </p>
                    </div>

                    <div class="chat-header-actions">

                        <select id="sourceCourseSelect">
                            <option value="Software Engineering">
                                Software Engineering
                            </option>

                            <option value="Calculus">
                                Calculus
                            </option>
                        </select>

                        <button
                            type="button"
                            class="source-button"
                            id="changeSourceButton"
                        >
                            <i data-lucide="file-text"></i>
                            Change source
                        </button>

                        <button
                            type="button"
                            class="source-button"
                            id="clearChatButton"
                        >
                            <i data-lucide="trash-2"></i>
                            Clear chat
                        </button>

                    </div>

                </header>

                <div
                    class="chat-messages"
                    id="chatMessages"
                >

                    <!-- AI message -->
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
                                Hello! I can help you understand software
                                testing concepts. Ask me about unit testing,
                                integration testing, validation, verification,
                                or test planning.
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

                    <!-- User message -->
                    <article
                        class="message user-message"
                        data-message-type="user"
                    >

                        <div class="message-bubble">

                            <span class="message-author">
                                You
                            </span>

                            <p>
                                What is the difference between verification
                                and validation?
                            </p>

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

                    </article>

                    <!-- AI answer -->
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
                                Verification checks whether the software is
                                being built correctly according to its
                                specifications. Validation checks whether the
                                correct software is being built for the user’s
                                actual needs.
                            </p>

                            <div class="answer-note">

                                <i data-lucide="lightbulb"></i>

                                <span>
                                    Quick memory tip: verification asks
                                    “Are we building the product right?”
                                    Validation asks “Are we building the
                                    right product?”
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

                    </article>

                </div>

                <div
                    class="suggested-prompts"
                    id="suggestedPrompts"
                >

                    <button
                        type="button"
                        data-prompt="Explain this more simply"
                    >
                        Explain this more simply
                    </button>

                    <button
                        type="button"
                        data-prompt="Give me an example"
                    >
                        Give me an example
                    </button>

                    <button
                        type="button"
                        data-prompt="Create a practice question"
                    >
                        Create a practice question
                    </button>

                </div>

                <form
                    class="chat-composer"
                    id="chatForm"
                >

                    <button
                        type="button"
                        class="composer-icon-button"
                        id="attachFileButton"
                        aria-label="Attach file"
                    >
                        <i data-lucide="paperclip"></i>
                    </button>

                    <textarea
                        id="chatInput"
                        placeholder="Ask a question about your document..."
                        rows="1"
                        required
                    ></textarea>

                    <button
                        type="submit"
                        class="send-button"
                        aria-label="Send message"
                    >
                        <i data-lucide="send"></i>
                    </button>

                </form>

            </section>

        </section>

    </main>

</div>

<?php include("../components/confirm-modal.php"); ?>
<?php include("../components/toast.php"); ?>

<script src="../assets/js/crud.js?v=2"></script>
<script src="../assets/js/ai-tutor.js?v=2"></script>

<script>
    lucide.createIcons();
</script>

</body>
</html>