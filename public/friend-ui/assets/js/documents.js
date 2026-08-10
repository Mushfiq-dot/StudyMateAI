document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("uploadModal");

    // Move the modal directly under <body> so fixed positioning
    // is not affected by transformed parent elements.
    if (modal && modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    const openButton = document.getElementById("openUploadModal");
    const closeButton = document.getElementById("closeUploadModal");
    const cancelButton = document.getElementById("cancelUploadModal");
    const overlay = document.getElementById("closeUploadModalOverlay");

    const form = document.getElementById("documentForm");
    const documentsList = document.getElementById("documentsList");
    const titleInput = document.getElementById("document_title");
    const hiddenCourseInput = document.getElementById("course");
    const fileInput = document.getElementById("document_file");
    const searchInput = document.getElementById("documentSearch");
    const courseFilter = document.getElementById(
        "documentCourseFilter"
    );

    const modalTitle = document.getElementById(
        "documentModalTitle"
    );

    const modalDescription = document.getElementById(
        "documentModalDescription"
    );

    const submitText = document.getElementById(
        "documentSubmitText"
    );

    const selectedName = document.getElementById(
        "selectedDocumentName"
    );

    const selectedDetails = document.getElementById(
        "selectedDocumentDetails"
    );

    if (
        !modal ||
        !openButton ||
        !closeButton ||
        !cancelButton ||
        !overlay ||
        !form ||
        !documentsList ||
        !titleInput ||
        !fileInput ||
        !searchInput ||
        !courseFilter ||
        !modalTitle ||
        !modalDescription ||
        !submitText ||
        !selectedName ||
        !selectedDetails
    ) {
        console.warn(
            "Documents page could not initialize because required elements are missing."
        );

        return;
    }

    /*
     * The upload form no longer shows a course selector.
     * New documents automatically use this course.
     */
    const DEFAULT_COURSE = "General";

    /*
     * Keep only the course filter displayed in the toolbar.
     */
    const courseFilterCombo =
        typeof createCourseCombo === "function"
            ? createCourseCombo({
                  wrapId: "documentCourseFilterCombo",
                  inputId: "documentCourseFilterInput",
                  hiddenId: "documentCourseFilter",
                  includeAllOption: true,
              })
            : null;

    courseFilterCombo?.reset();

    let editingCard = null;
    let replacingCard = null;

    const showToast = (title, message) => {
        if (typeof window.showCrudToast === "function") {
            window.showCrudToast(title, message);
        }
    };

    const refreshIcons = () => {
        if (window.lucide) {
            window.lucide.createIcons();
        }
    };

    const escapeHTML = (value) =>
        String(value)
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;")
            .replaceAll("'", "&#039;");

    const resetForm = () => {
        form.reset();

        if (hiddenCourseInput) {
            hiddenCourseInput.value = DEFAULT_COURSE;
        }

        editingCard = null;
        replacingCard = null;

        modalTitle.textContent = "Upload a document";

        modalDescription.textContent =
            "Add a PDF or DOCX file to your study materials.";

        submitText.textContent = "Upload document";

        selectedName.textContent = "Drop your file here";

        selectedDetails.textContent =
            "or click to browse PDF and DOCX files";
    };

    const openModal = (mode = "create", card = null) => {
        resetForm();

        if (mode === "edit" && card) {
            editingCard = card;

            modalTitle.textContent = "Edit document";

            modalDescription.textContent =
                "Update the document title.";

            submitText.textContent = "Save changes";

            titleInput.value =
                card.dataset.documentTitle || "";

            if (hiddenCourseInput) {
                hiddenCourseInput.value =
                    card.dataset.documentCourse ||
                    DEFAULT_COURSE;
            }

            selectedName.textContent =
                card.dataset.documentTitle ||
                "Current document";

            selectedDetails.textContent =
                "The current file will remain unchanged.";
        }

        if (mode === "replace" && card) {
            replacingCard = card;

            modalTitle.textContent = "Replace document";

            modalDescription.textContent =
                "Choose a new PDF or DOCX file.";

            submitText.textContent = "Replace file";

            titleInput.value =
                card.dataset.documentTitle || "";

            if (hiddenCourseInput) {
                hiddenCourseInput.value =
                    card.dataset.documentCourse ||
                    DEFAULT_COURSE;
            }

            selectedName.textContent =
                "Drop your replacement file here";

            selectedDetails.textContent =
                "or click to browse PDF and DOCX files";
        }

        modal.classList.add("is-open");
        document.body.classList.add("modal-open");

        requestAnimationFrame(() => {
            titleInput.focus();
        });
    };

    const closeModal = () => {
        if (!modal.classList.contains("is-open")) {
            return;
        }

        modal.classList.remove("is-open");
        document.body.classList.remove("modal-open");

        resetForm();
    };

    const getFileType = (fileName) =>
        fileName.split(".").pop()?.toUpperCase() || "FILE";

    const getFileSize = (file) =>
        `${(file.size / 1024 / 1024).toFixed(2)} MB`;

    const isAllowedFile = (file) => {
        const type = getFileType(file.name);

        return ["PDF", "DOCX"].includes(type);
    };

    const createDocumentCard = (
        title,
        course,
        type,
        size
    ) => {
        const card = document.createElement("article");

        card.className = "document-card";
        card.dataset.documentTitle = title;
        card.dataset.documentCourse = course;
        card.dataset.documentType = type;
        card.dataset.documentSize = size;

        card.innerHTML = `
            <div class="document-type">
                ${escapeHTML(type)}
            </div>

            <div class="document-info">
                <h2>${escapeHTML(title)}</h2>

                <p>
                    <span class="document-course">
                        ${escapeHTML(course)}
                    </span>
                    &bull; New document &bull;
                    ${escapeHTML(size)}
                </p>

                <div class="document-tags">
                    <span>Uploaded</span>
                </div>
            </div>

            <div class="document-card-right">
                <div class="document-actions">
                    <button
                        type="button"
                        class="document-summary-button"
                    >
                        <i data-lucide="sparkles"></i>
                        Summarize
                    </button>

                    <button
                        type="button"
                        class="document-ai-button"
                    >
                        <i data-lucide="message-square"></i>
                        Ask AI
                    </button>
                </div>

                <div class="crud-action-wrap">
                    <button
                        type="button"
                        class="crud-action-trigger"
                        aria-label="Document actions"
                    >
                        <i data-lucide="ellipsis"></i>
                    </button>

                    <div class="crud-action-menu">
                        <button
                            type="button"
                            class="edit-document-action"
                        >
                            <i data-lucide="pencil"></i>
                            Edit details
                        </button>

                        <button
                            type="button"
                            class="rename-document-action"
                        >
                            <i data-lucide="type"></i>
                            Rename
                        </button>

                        <button
                            type="button"
                            class="replace-document-action"
                        >
                            <i data-lucide="refresh-cw"></i>
                            Replace file
                        </button>

                        <button
                            type="button"
                            class="download-document-action"
                        >
                            <i data-lucide="download"></i>
                            Download
                        </button>

                        <button
                            type="button"
                            class="duplicate-document-action"
                        >
                            <i data-lucide="copy"></i>
                            Duplicate
                        </button>

                        <button
                            type="button"
                            class="delete-document-action danger"
                        >
                            <i data-lucide="trash-2"></i>
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        `;

        documentsList.prepend(card);
        refreshIcons();
    };

    const updateDocumentCard = (
        card,
        title,
        course
    ) => {
        card.dataset.documentTitle = title;
        card.dataset.documentCourse = course;

        const titleElement = card.querySelector(
            ".document-info h2"
        );

        const courseElement = card.querySelector(
            ".document-course"
        );

        if (titleElement) {
            titleElement.textContent = title;
        }

        if (courseElement) {
            courseElement.textContent = course;
        }
    };

    const renameDocument = (card) => {
        const currentTitle =
            card.dataset.documentTitle || "";

        const newTitle = window.prompt(
            "Enter the new document name:",
            currentTitle
        );

        if (newTitle === null) {
            return;
        }

        const cleanTitle = newTitle.trim();

        if (!cleanTitle) {
            showToast(
                "Invalid title",
                "Document title cannot be empty."
            );

            return;
        }

        card.dataset.documentTitle = cleanTitle;

        const titleElement = card.querySelector(
            ".document-info h2"
        );

        if (titleElement) {
            titleElement.textContent = cleanTitle;
        }

        showToast(
            "Document renamed",
            `"${cleanTitle}" was renamed successfully.`
        );

        filterDocuments();
    };

    const duplicateDocument = (card) => {
        const title =
            `${card.dataset.documentTitle || "Document"} Copy`;

        createDocumentCard(
            title,
            card.dataset.documentCourse ||
                DEFAULT_COURSE,
            card.dataset.documentType || "PDF",
            card.dataset.documentSize || "0 MB"
        );

        showToast(
            "Document duplicated",
            `"${title}" was created successfully.`
        );

        filterDocuments();
    };

    const deleteDocument = (card) => {
        const title =
            card.dataset.documentTitle ||
            "this document";

        const removeDocument = () => {
            card.remove();

            showToast(
                "Document deleted",
                `"${title}" was removed successfully.`
            );
        };

        if (
            typeof window.openCrudConfirm === "function"
        ) {
            window.openCrudConfirm({
                titleText: "Delete this document?",
                messageText:
                    `Are you sure you want to delete "${title}"?`,
                buttonText: "Delete document",
                callback: removeDocument,
            });

            return;
        }

        if (window.confirm(`Delete "${title}"?`)) {
            removeDocument();
        }
    };

    function filterDocuments() {
        const query =
            searchInput.value
                .trim()
                .toLowerCase();

        const selectedCourse =
            courseFilter.value || "all";

        documentsList
            .querySelectorAll(".document-card")
            .forEach((card) => {
                const title =
                    card.dataset.documentTitle
                        ?.toLowerCase() || "";

                const course =
                    card.dataset.documentCourse || "";

                const matchesSearch =
                    title.includes(query);

                const matchesCourse =
                    selectedCourse === "all" ||
                    selectedCourse === course;

                card.style.display =
                    matchesSearch && matchesCourse
                        ? ""
                        : "none";
            });
    }

    openButton.addEventListener("click", () => {
        openModal();
    });

    closeButton.addEventListener(
        "click",
        closeModal
    );

    cancelButton.addEventListener(
        "click",
        closeModal
    );

    overlay.addEventListener(
        "click",
        closeModal
    );

    fileInput.addEventListener("change", () => {
        const file = fileInput.files?.[0];

        if (!file) {
            selectedName.textContent =
                "Drop your file here";

            selectedDetails.textContent =
                "or click to browse PDF and DOCX files";

            return;
        }

        if (!isAllowedFile(file)) {
            showToast(
                "Invalid file",
                "Please select a PDF or DOCX file."
            );

            fileInput.value = "";

            selectedName.textContent =
                "Drop your file here";

            selectedDetails.textContent =
                "or click to browse PDF and DOCX files";

            return;
        }

        selectedName.textContent = file.name;

        selectedDetails.textContent =
            `${getFileSize(file)} selected`;
    });

    form.addEventListener("submit", (event) => {
        event.preventDefault();

        const title = titleInput.value.trim();

        const course =
            hiddenCourseInput?.value ||
            DEFAULT_COURSE;

        const file = fileInput.files?.[0];

        if (!title) {
            showToast(
                "Missing information",
                "Enter a document title."
            );

            titleInput.focus();
            return;
        }

        if (editingCard) {
            updateDocumentCard(
                editingCard,
                title,
                course
            );

            showToast(
                "Document updated",
                `"${title}" was updated successfully.`
            );

            closeModal();
            filterDocuments();

            return;
        }

        if (replacingCard) {
            if (!file) {
                showToast(
                    "File required",
                    "Please select a replacement file."
                );

                return;
            }

            if (!isAllowedFile(file)) {
                showToast(
                    "Invalid file",
                    "Please select a PDF or DOCX file."
                );

                return;
            }

            const type = getFileType(file.name);
            const size = getFileSize(file);

            replacingCard.dataset.documentType =
                type;

            replacingCard.dataset.documentSize =
                size;

            const typeElement =
                replacingCard.querySelector(
                    ".document-type"
                );

            if (typeElement) {
                typeElement.textContent = type;
            }

            updateDocumentCard(
                replacingCard,
                title,
                course
            );

            showToast(
                "File replaced",
                `"${title}" was replaced successfully.`
            );

            closeModal();
            filterDocuments();

            return;
        }

        if (!file) {
            showToast(
                "File required",
                "Please select a PDF or DOCX file."
            );

            return;
        }

        if (!isAllowedFile(file)) {
            showToast(
                "Invalid file",
                "Please select a PDF or DOCX file."
            );

            return;
        }

        createDocumentCard(
            title,
            course,
            getFileType(file.name),
            getFileSize(file)
        );

        showToast(
            "Document uploaded",
            `"${title}" was added successfully.`
        );

        closeModal();
        filterDocuments();
    });

    document.addEventListener(
        "click",
        (event) => {
            const action = event.target.closest(
                ".edit-document-action, " +
                ".rename-document-action, " +
                ".replace-document-action, " +
                ".download-document-action, " +
                ".duplicate-document-action, " +
                ".delete-document-action, " +
                ".document-summary-button, " +
                ".document-ai-button, " +
                ".view-document-button"
            );

            if (!action) {
                return;
            }

            const card = action.closest(
                ".document-card"
            );

            if (!card) {
                return;
            }

            if (
                action.classList.contains(
                    "edit-document-action"
                )
            ) {
                openModal("edit", card);
                return;
            }

            if (
                action.classList.contains(
                    "rename-document-action"
                )
            ) {
                renameDocument(card);
                return;
            }

            if (
                action.classList.contains(
                    "replace-document-action"
                )
            ) {
                openModal("replace", card);
                return;
            }

            if (
                action.classList.contains(
                    "duplicate-document-action"
                )
            ) {
                duplicateDocument(card);
                return;
            }

            if (
                action.classList.contains(
                    "delete-document-action"
                )
            ) {
                deleteDocument(card);
                return;
            }

            if (
                action.classList.contains(
                    "download-document-action"
                )
            ) {
                showToast(
                    "Download unavailable",
                    "Real downloads require backend storage."
                );

                return;
            }

            if (
                action.classList.contains(
                    "document-summary-button"
                )
            ) {
                showToast(
                    "Summary requested",
                    "AI summary generation will be connected later."
                );

                return;
            }

            if (
                action.classList.contains(
                    "document-ai-button"
                )
            ) {
                showToast(
                    "AI Tutor",
                    "Chat with this document will be connected later."
                );

                return;
            }

            if (
                action.classList.contains(
                    "view-document-button"
                )
            ) {
                showToast(
                    "Document preview",
                    "Preview will be connected later."
                );
            }
        }
    );

    searchInput.addEventListener(
        "input",
        filterDocuments
    );

    courseFilter.addEventListener(
        "change",
        filterDocuments
    );

    document.addEventListener(
        "keydown",
        (event) => {
            if (
                event.key === "Escape" &&
                modal.classList.contains("is-open")
            ) {
                closeModal();
            }
        }
    );

    resetForm();
    refreshIcons();
});