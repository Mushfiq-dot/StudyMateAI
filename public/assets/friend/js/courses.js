document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("courseModal");
    const openButton = document.getElementById("openCourseModal");
    const openCardButton = document.getElementById("openCourseModalCard");
    const closeButton = document.getElementById("closeCourseModal");
    const cancelButton = document.getElementById("cancelCourseModal");
    const overlay = document.getElementById("courseModalOverlay");

    const form = document.getElementById("courseForm");
    const courseGrid = document.getElementById("courseGrid");

    const codeInput = document.getElementById("courseCode");
    const nameInput = document.getElementById("courseName");
    const semesterInput = document.getElementById("courseSemester");
    const descriptionInput =
        document.getElementById("courseDescription");

    const modalTitle =
        document.getElementById("courseModalTitle");

    const modalDescription =
        document.getElementById("courseModalDescription");

    const saveButtonText =
        document.getElementById("courseSaveButtonText");

    const searchInput =
        document.getElementById("courseSearch");

    const semesterFilter =
        document.getElementById("semesterFilter");

    let editingCard = null;

    function escapeHTML(value) {
        return String(value)
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;")
            .replaceAll("'", "&#039;");
    }

    function refreshIcons() {
        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    function openModal(card = null) {
        editingCard = card;

        if (card) {
            if (modalTitle) {
                modalTitle.textContent = "Edit course";
            }

            if (modalDescription) {
                modalDescription.textContent =
                    "Update the selected course information.";
            }

            if (saveButtonText) {
                saveButtonText.textContent = "Update course";
            }

            if (codeInput) {
                codeInput.value =
                    card.dataset.courseCode || "";
            }

            if (nameInput) {
                nameInput.value =
                    card.dataset.courseName || "";
            }

            if (semesterInput) {
                semesterInput.value =
                    card.dataset.courseSemester || "";
            }

            if (descriptionInput) {
                descriptionInput.value =
                    card.dataset.courseDescription || "";
            }
        } else {
            editingCard = null;

            if (modalTitle) {
                modalTitle.textContent = "Create a course";
            }

            if (modalDescription) {
                modalDescription.textContent =
                    "Add a new course to your academic workspace.";
            }

            if (saveButtonText) {
                saveButtonText.textContent = "Save course";
            }

            form?.reset();
        }

        modal?.classList.add("is-open");
        document.body.classList.add("course-modal-open");
    }

    function closeModal() {
        modal?.classList.remove("is-open");
        document.body.classList.remove("course-modal-open");

        form?.reset();
        editingCard = null;
    }

    function createCourseCard(
        code,
        name,
        semester,
        description
    ) {
        const card = document.createElement("article");

        card.className = "course-card";

        card.dataset.courseCode = code;
        card.dataset.courseName = name;
        card.dataset.courseSemester = semester;
        card.dataset.courseDescription = description;

        card.innerHTML = `
            <div class="course-card-top">

                <span class="course-code teal">
                    ${escapeHTML(code)}
                </span>

                <div class="crud-action-wrap">

                    <button
                        type="button"
                        class="crud-action-trigger"
                        aria-label="Course actions"
                    >
                        <i data-lucide="ellipsis"></i>
                    </button>

                    <div class="crud-action-menu">

                        <button
                            type="button"
                            class="edit-course-action"
                        >
                            <i data-lucide="pencil"></i>
                            Edit course
                        </button>

                        <button
                            type="button"
                            class="rename-course-action"
                        >
                            <i data-lucide="type"></i>
                            Rename course
                        </button>

                        <button
                            type="button"
                            class="duplicate-course-action"
                        >
                            <i data-lucide="copy"></i>
                            Duplicate course
                        </button>

                        <button
                            type="button"
                            class="delete-course-action danger"
                        >
                            <i data-lucide="trash-2"></i>
                            Delete course
                        </button>

                    </div>

                </div>

            </div>

            <h2>${escapeHTML(name)}</h2>

            <p>
                ${escapeHTML(
                    description ||
                    "No course description added."
                )}
            </p>

            <div class="course-meta">

                <span>
                    <i data-lucide="files"></i>
                    0 documents
                </span>

                <span class="course-semester">
                    <i data-lucide="calendar-days"></i>
                    ${escapeHTML(semester)}
                </span>

            </div>

            <div class="course-progress-copy">
                <span>Course progress</span>
                <strong>0%</strong>
            </div>

            <div class="course-progress-track">
                <div style="width: 0%"></div>
            </div>

            <a href="#" class="open-course-button">
                Open course
                <i data-lucide="arrow-up-right"></i>
            </a>
        `;

        const createCard =
            document.getElementById(
                "openCourseModalCard"
            );

        courseGrid?.insertBefore(
            card,
            createCard
        );

        refreshIcons();

        return card;
    }

    function updateCourseCard(
        card,
        code,
        name,
        semester,
        description
    ) {
        card.dataset.courseCode = code;
        card.dataset.courseName = name;
        card.dataset.courseSemester = semester;
        card.dataset.courseDescription = description;

        const codeElement =
            card.querySelector(".course-code");

        const titleElement =
            card.querySelector("h2");

        const descriptionElement =
            card.querySelector(":scope > p");

        const semesterElement =
            card.querySelector(".course-semester");

        if (codeElement) {
            codeElement.textContent = code;
        }

        if (titleElement) {
            titleElement.textContent = name;
        }

        if (descriptionElement) {
            descriptionElement.textContent =
                description ||
                "No course description added.";
        }

        if (semesterElement) {
            semesterElement.innerHTML = `
                <i data-lucide="calendar-days"></i>
                ${escapeHTML(semester)}
            `;
        }

        refreshIcons();
    }

    function renameCourse(card) {
        const currentName =
            card.dataset.courseName || "";

        const newName = window.prompt(
            "Enter the new course name:",
            currentName
        );

        if (!newName || !newName.trim()) {
            return;
        }

        const cleanName = newName.trim();

        card.dataset.courseName = cleanName;

        const heading =
            card.querySelector("h2");

        if (heading) {
            heading.textContent = cleanName;
        }

        window.showCrudToast?.(
            "Course renamed",
            `"${cleanName}" was renamed successfully.`
        );

        filterCourses();
    }

    function duplicateCourse(card) {
        const originalCode =
            card.dataset.courseCode || "COURSE";

        const originalName =
            card.dataset.courseName || "Course";

        const semester =
            card.dataset.courseSemester ||
            "Summer 2026";

        const description =
            card.dataset.courseDescription || "";

        const newCode =
            `${originalCode}-COPY`;

        const newName =
            `${originalName} Copy`;

        createCourseCard(
            newCode,
            newName,
            semester,
            description
        );

        window.showCrudToast?.(
            "Course duplicated",
            `"${newName}" was created successfully.`
        );

        filterCourses();
    }

    function deleteCourse(card) {
        const courseName =
            card.dataset.courseName ||
            "this course";

        if (window.openCrudConfirm) {
            window.openCrudConfirm({
                titleText: "Delete this course?",
                messageText:
                    `Are you sure you want to delete ` +
                    `"${courseName}"? This action cannot be undone.`,
                buttonText: "Delete course",
                callback: () => {
                    card.remove();

                    window.showCrudToast?.(
                        "Course deleted",
                        `"${courseName}" was removed successfully.`
                    );
                }
            });
        } else {
            const confirmed =
                window.confirm(
                    `Delete "${courseName}"?`
                );

            if (confirmed) {
                card.remove();
            }
        }
    }

    function filterCourses() {
        const searchValue =
            searchInput?.value
                .trim()
                .toLowerCase() || "";

        const selectedSemester =
            semesterFilter?.value || "all";

        document
            .querySelectorAll(".course-card")
            .forEach((card) => {
                const code =
                    card.dataset.courseCode
                        ?.toLowerCase() || "";

                const name =
                    card.dataset.courseName
                        ?.toLowerCase() || "";

                const semester =
                    card.dataset.courseSemester || "";

                const matchesSearch =
                    code.includes(searchValue) ||
                    name.includes(searchValue);

                const matchesSemester =
                    selectedSemester === "all" ||
                    semester === selectedSemester;

                card.style.display =
                    matchesSearch &&
                    matchesSemester
                        ? ""
                        : "none";
            });
    }

    openButton?.addEventListener(
        "click",
        () => {
            openModal();
        }
    );

    openCardButton?.addEventListener(
        "click",
        () => {
            openModal();
        }
    );

    closeButton?.addEventListener(
        "click",
        closeModal
    );

    cancelButton?.addEventListener(
        "click",
        closeModal
    );

    overlay?.addEventListener(
        "click",
        closeModal
    );

    document.addEventListener(
        "keydown",
        (event) => {
            if (event.key === "Escape") {
                closeModal();
            }
        }
    );

    form?.addEventListener(
        "submit",
        (event) => {
            event.preventDefault();

            const code =
                codeInput?.value.trim();

            const name =
                nameInput?.value.trim();

            const semester =
                semesterInput?.value;

            const description =
                descriptionInput?.value.trim() || "";

            if (!code || !name || !semester) {
                return;
            }

            if (editingCard) {
                updateCourseCard(
                    editingCard,
                    code,
                    name,
                    semester,
                    description
                );

                window.showCrudToast?.(
                    "Course updated",
                    `"${name}" was updated successfully.`
                );
            } else {
                createCourseCard(
                    code,
                    name,
                    semester,
                    description
                );

                window.showCrudToast?.(
                    "Course created",
                    `"${name}" was added successfully.`
                );
            }

            closeModal();
            filterCourses();
        }
    );

    document.addEventListener(
        "click",
        (event) => {
            const editButton =
                event.target.closest(
                    ".edit-course-action"
                );

            const renameButton =
                event.target.closest(
                    ".rename-course-action"
                );

            const duplicateButton =
                event.target.closest(
                    ".duplicate-course-action"
                );

            const deleteButton =
                event.target.closest(
                    ".delete-course-action"
                );

            const openCourseLink =
                event.target.closest(
                    ".open-course-button"
                );

            const card =
                event.target.closest(
                    ".course-card"
                );

            if (editButton && card) {
                openModal(card);
                return;
            }

            if (renameButton && card) {
                renameCourse(card);
                return;
            }

            if (duplicateButton && card) {
                duplicateCourse(card);
                return;
            }

            if (deleteButton && card) {
                deleteCourse(card);
                return;
            }

            if (openCourseLink) {
                event.preventDefault();

                window.showCrudToast?.(
                    "Course details",
                    "Course details are not available yet."
                );
            }
        }
    );

    searchInput?.addEventListener(
        "input",
        filterCourses
    );

    semesterFilter?.addEventListener(
        "change",
        filterCourses
    );

    refreshIcons();
});
