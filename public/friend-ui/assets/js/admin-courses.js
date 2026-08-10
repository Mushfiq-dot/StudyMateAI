document.addEventListener("DOMContentLoaded", () => {
    const courseModal =
        document.getElementById("adminCourseModal");

    const courseModalOverlay =
        document.getElementById("adminCourseModalOverlay");

    const openCourseModalButton =
        document.getElementById("openAdminCourseModal");

    const closeCourseModalButton =
        document.getElementById("closeAdminCourseModal");

    const cancelCourseModalButton =
        document.getElementById("cancelAdminCourseModal");

    const courseForm =
        document.getElementById("adminCourseForm");

    const courseModalTitle =
        document.getElementById("adminCourseModalTitle");

    const courseModalDescription =
        document.getElementById("adminCourseModalDescription");

    const courseSubmitText =
        document.getElementById("adminCourseSubmitText");

    const codeInput =
        document.getElementById("adminCourseCode");

    const nameInput =
        document.getElementById("adminCourseName");

    const semesterInput =
        document.getElementById("adminCourseSemester");

    const statusInput =
        document.getElementById("adminCourseStatus");

    const instructorInput =
        document.getElementById("adminCourseInstructor");

    const descriptionInput =
        document.getElementById("adminCourseDescription");

    const studentsInput =
        document.getElementById("adminCourseStudents");

    const documentsInput =
        document.getElementById("adminCourseDocuments");

    const courseGrid =
        document.getElementById("adminCourseGrid");

    const searchInput =
        document.getElementById("adminCourseSearch");

    const semesterFilter =
        document.getElementById("adminSemesterFilter");

    const statusFilter =
        document.getElementById("adminCourseStatusFilter");

    const resultCount =
        document.getElementById("adminCourseResultCount");

    const emptyState =
        document.getElementById("adminCourseEmptyState");

    const totalCourses =
        document.getElementById("totalAdminCourses");

    const activeCourses =
        document.getElementById("activeAdminCourses");

    const archivedCourses =
        document.getElementById("archivedAdminCourses");

    const draftCourses =
        document.getElementById("draftAdminCourses");

    const exportButton =
        document.getElementById("exportCoursesButton");

    let editingCard = null;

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

    function capitalize(value) {
        const text = String(value).toLowerCase();

        return (
            text.charAt(0).toUpperCase() +
            text.slice(1)
        );
    }

    function getCards() {
        return Array.from(
            courseGrid?.querySelectorAll(
                ".admin-course-card"
            ) || []
        );
    }

    function getCodeColorClass(code) {
        const colors = [
            "teal",
            "violet",
            "blue",
            "coral"
        ];

        const sum = String(code)
            .split("")
            .reduce(
                (total, character) =>
                    total + character.charCodeAt(0),
                0
            );

        return colors[sum % colors.length];
    }

    function updateStatistics() {
        const cards = getCards();

        const activeCount =
            cards.filter(
                (card) =>
                    card.dataset.courseStatus ===
                    "active"
            ).length;

        const archivedCount =
            cards.filter(
                (card) =>
                    card.dataset.courseStatus ===
                    "archived"
            ).length;

        const draftCount =
            cards.filter(
                (card) =>
                    card.dataset.courseStatus ===
                    "draft"
            ).length;

        if (totalCourses) {
            totalCourses.textContent =
                cards.length;
        }

        if (activeCourses) {
            activeCourses.textContent =
                activeCount;
        }

        if (archivedCourses) {
            archivedCourses.textContent =
                archivedCount;
        }

        if (draftCourses) {
            draftCourses.textContent =
                draftCount;
        }
    }

    function updateVisibleCount() {
        const visibleCards =
            getCards().filter(
                (card) =>
                    !card.classList.contains(
                        "is-hidden"
                    )
            );

        if (resultCount) {
            resultCount.textContent =
                `${visibleCards.length} ${
                    visibleCards.length === 1
                        ? "course"
                        : "courses"
                }`;
        }

        if (emptyState) {
            emptyState.hidden =
                visibleCards.length !== 0;
        }
    }

    function resetCourseModal() {
        courseForm?.reset();

        editingCard = null;

        if (courseModalTitle) {
            courseModalTitle.textContent =
                "Add a new course";
        }

        if (courseModalDescription) {
            courseModalDescription.textContent =
                "Create a frontend course record.";
        }

        if (courseSubmitText) {
            courseSubmitText.textContent =
                "Save course";
        }

        if (statusInput) {
            statusInput.value = "active";
        }

        if (studentsInput) {
            studentsInput.value = "0";
        }

        if (documentsInput) {
            documentsInput.value = "0";
        }
    }

    function openCourseModal(card = null) {
        resetCourseModal();

        if (card) {
            editingCard = card;

            if (courseModalTitle) {
                courseModalTitle.textContent =
                    "Edit course";
            }

            if (courseModalDescription) {
                courseModalDescription.textContent =
                    "Update the selected course information.";
            }

            if (courseSubmitText) {
                courseSubmitText.textContent =
                    "Update course";
            }

            codeInput.value =
                card.dataset.courseCode || "";

            nameInput.value =
                card.dataset.courseName || "";

            semesterInput.value =
                card.dataset.courseSemester || "";

            statusInput.value =
                card.dataset.courseStatus || "active";

            instructorInput.value =
                card.dataset.courseInstructor || "";

            descriptionInput.value =
                card.dataset.courseDescription || "";

            studentsInput.value =
                card.dataset.courseStudents || "0";

            documentsInput.value =
                card.dataset.courseDocuments || "0";
        }

        courseModal?.classList.add("is-open");

        document.body.classList.add(
            "admin-course-modal-open"
        );

        window.setTimeout(() => {
            codeInput?.focus();
        }, 100);
    }

    function closeCourseModal() {
        courseModal?.classList.remove("is-open");

        document.body.classList.remove(
            "admin-course-modal-open"
        );

        resetCourseModal();
    }

    function buildCourseCard({
        code,
        name,
        semester,
        status,
        instructor,
        description,
        students,
        documents
    }) {
        const card =
            document.createElement("article");

        const colorClass =
            getCodeColorClass(code);

        card.className =
            "admin-course-card";

        card.dataset.courseName = name;
        card.dataset.courseCode = code;
        card.dataset.courseSemester = semester;
        card.dataset.courseStatus = status;
        card.dataset.courseInstructor = instructor;
        card.dataset.courseDescription = description;
        card.dataset.courseStudents = students;
        card.dataset.courseDocuments = documents;

        card.innerHTML = `
            <div class="admin-course-card-top">

                <span
                    class="admin-course-code ${escapeHTML(
                        colorClass
                    )}"
                >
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
                            class="edit-admin-course-action"
                        >
                            <i data-lucide="pencil"></i>
                            Edit course
                        </button>

                        <button
                            type="button"
                            class="rename-admin-course-action"
                        >
                            <i data-lucide="type"></i>
                            Rename course
                        </button>

                        <button
                            type="button"
                            class="duplicate-admin-course-action"
                        >
                            <i data-lucide="copy"></i>
                            Duplicate course
                        </button>

                        <button
                            type="button"
                            class="toggle-admin-course-action"
                        >
                            <i data-lucide="archive"></i>
                            Change status
                        </button>

                        <button
                            type="button"
                            class="delete-admin-course-action danger"
                        >
                            <i data-lucide="trash-2"></i>
                            Delete course
                        </button>

                    </div>

                </div>

            </div>

            <div class="admin-course-card-content">

                <div class="admin-course-title-row">

                    <h3>
                        ${escapeHTML(name)}
                    </h3>

                    <span
                        class="admin-course-status ${escapeHTML(
                            status
                        )}"
                    >
                        ${escapeHTML(
                            capitalize(status)
                        )}
                    </span>

                </div>

                <p>
                    ${escapeHTML(description)}
                </p>

            </div>

            <div class="admin-course-details">

                <span>
                    <i data-lucide="calendar-days"></i>

                    <strong class="admin-course-semester">
                        ${escapeHTML(semester)}
                    </strong>
                </span>

                <span>
                    <i data-lucide="user-round"></i>

                    <strong class="admin-course-instructor">
                        ${escapeHTML(instructor)}
                    </strong>
                </span>

            </div>

            <div class="admin-course-metrics">

                <div>
                    <small>Students</small>

                    <strong class="admin-course-students">
                        ${escapeHTML(students)}
                    </strong>
                </div>

                <div>
                    <small>Documents</small>

                    <strong class="admin-course-documents">
                        ${escapeHTML(documents)}
                    </strong>
                </div>

            </div>

            <div class="admin-course-card-actions">

                <button
                    type="button"
                    class="admin-course-view-button"
                >
                    <i data-lucide="eye"></i>
                    View details
                </button>

                <button
                    type="button"
                    class="admin-course-edit-button"
                >
                    <i data-lucide="pencil"></i>
                    Edit
                </button>

            </div>
        `;

        return card;
    }

    function updateCourseCard(
        card,
        {
            code,
            name,
            semester,
            status,
            instructor,
            description,
            students,
            documents
        }
    ) {
        card.dataset.courseName = name;
        card.dataset.courseCode = code;
        card.dataset.courseSemester = semester;
        card.dataset.courseStatus = status;
        card.dataset.courseInstructor = instructor;
        card.dataset.courseDescription = description;
        card.dataset.courseStudents = students;
        card.dataset.courseDocuments = documents;

        const codeElement =
            card.querySelector(
                ".admin-course-code"
            );

        const titleElement =
            card.querySelector(
                ".admin-course-title-row h3"
            );

        const statusElement =
            card.querySelector(
                ".admin-course-status"
            );

        const descriptionElement =
            card.querySelector(
                ".admin-course-card-content p"
            );

        const semesterElement =
            card.querySelector(
                ".admin-course-semester"
            );

        const instructorElement =
            card.querySelector(
                ".admin-course-instructor"
            );

        const studentsElement =
            card.querySelector(
                ".admin-course-students"
            );

        const documentsElement =
            card.querySelector(
                ".admin-course-documents"
            );

        if (codeElement) {
            codeElement.textContent = code;

            codeElement.className =
                `admin-course-code ${getCodeColorClass(
                    code
                )}`;
        }

        if (titleElement) {
            titleElement.textContent = name;
        }

        if (statusElement) {
            statusElement.className =
                `admin-course-status ${status}`;

            statusElement.textContent =
                capitalize(status);
        }

        if (descriptionElement) {
            descriptionElement.textContent =
                description;
        }

        if (semesterElement) {
            semesterElement.textContent =
                semester;
        }

        if (instructorElement) {
            instructorElement.textContent =
                instructor;
        }

        if (studentsElement) {
            studentsElement.textContent =
                students;
        }

        if (documentsElement) {
            documentsElement.textContent =
                documents;
        }

        refreshIcons();
    }

    function courseCodeExists(
        code,
        ignoredCard = null
    ) {
        return getCards().some((card) => {
            if (card === ignoredCard) {
                return false;
            }

            return (
                card.dataset.courseCode
                    ?.toLowerCase() ===
                code.toLowerCase()
            );
        });
    }

    function filterCourses() {
        const searchValue =
            searchInput?.value
                .trim()
                .toLowerCase() || "";

        const selectedSemester =
            semesterFilter?.value || "all";

        const selectedStatus =
            statusFilter?.value || "all";

        getCards().forEach((card) => {
            const name =
                card.dataset.courseName
                    ?.toLowerCase() || "";

            const code =
                card.dataset.courseCode
                    ?.toLowerCase() || "";

            const instructor =
                card.dataset.courseInstructor
                    ?.toLowerCase() || "";

            const semester =
                card.dataset.courseSemester || "";

            const status =
                card.dataset.courseStatus || "";

            const matchesSearch =
                name.includes(searchValue) ||
                code.includes(searchValue) ||
                instructor.includes(searchValue);

            const matchesSemester =
                selectedSemester === "all" ||
                selectedSemester === semester;

            const matchesStatus =
                selectedStatus === "all" ||
                selectedStatus === status;

            card.classList.toggle(
                "is-hidden",
                !(
                    matchesSearch &&
                    matchesSemester &&
                    matchesStatus
                )
            );
        });

        updateVisibleCount();
    }

    function renameCourse(card) {
        const currentName =
            card.dataset.courseName || "";

        const newName =
            window.prompt(
                "Enter the new course name:",
                currentName
            );

        if (newName === null) {
            return;
        }

        const cleanName =
            newName.trim();

        if (!cleanName) {
            showToast(
                "Invalid name",
                "Course name cannot be empty."
            );

            return;
        }

        card.dataset.courseName =
            cleanName;

        const title =
            card.querySelector(
                ".admin-course-title-row h3"
            );

        if (title) {
            title.textContent =
                cleanName;
        }

        filterCourses();

        showToast(
            "Course renamed",
            `"${cleanName}" was renamed successfully.`
        );
    }

    function duplicateCourse(card) {
        const copy = buildCourseCard({
            code:
                `${card.dataset.courseCode || "COURSE"}-COPY`,
            name:
                `${card.dataset.courseName || "Course"} Copy`,
            semester:
                card.dataset.courseSemester ||
                "Summer 2026",
            status:
                card.dataset.courseStatus ||
                "draft",
            instructor:
                card.dataset.courseInstructor ||
                "Unassigned",
            description:
                card.dataset.courseDescription ||
                "No course description.",
            students:
                card.dataset.courseStudents ||
                "0",
            documents:
                card.dataset.courseDocuments ||
                "0"
        });

        courseGrid?.prepend(copy);

        refreshIcons();
        updateStatistics();
        filterCourses();

        showToast(
            "Course duplicated",
            "A copy of the course was created successfully."
        );
    }

    function toggleCourseStatus(card) {
        const currentStatus =
            card.dataset.courseStatus ||
            "active";

        let nextStatus = "active";

        if (currentStatus === "active") {
            nextStatus = "archived";
        } else if (
            currentStatus === "archived"
        ) {
            nextStatus = "draft";
        }

        card.dataset.courseStatus =
            nextStatus;

        const statusElement =
            card.querySelector(
                ".admin-course-status"
            );

        if (statusElement) {
            statusElement.className =
                `admin-course-status ${nextStatus}`;

            statusElement.textContent =
                capitalize(nextStatus);
        }

        updateStatistics();
        filterCourses();

        showToast(
            "Course status updated",
            `Course status changed to ${capitalize(
                nextStatus
            )}.`
        );
    }

    function deleteCourse(card) {
        const name =
            card.dataset.courseName ||
            "this course";

        const removeCourse = () => {
            card.remove();

            updateStatistics();
            filterCourses();

            showToast(
                "Course deleted",
                `"${name}" was removed successfully.`
            );
        };

        if (
            typeof window.openCrudConfirm ===
            "function"
        ) {
            window.openCrudConfirm({
                titleText:
                    "Delete this course?",

                messageText:
                    `Are you sure you want to delete "${name}"?`,

                buttonText:
                    "Delete course",

                callback:
                    removeCourse
            });

            return;
        }

        if (
            window.confirm(
                `Delete "${name}"?`
            )
        ) {
            removeCourse();
        }
    }

    function viewCourse(card) {
        const name =
            card.dataset.courseName ||
            "Selected course";

        const code =
            card.dataset.courseCode || "";

        const instructor =
            card.dataset.courseInstructor || "";

        showToast(
            `${code} — ${name}`,
            `Instructor: ${instructor}`
        );
    }

    function exportCourses() {
        const cards = getCards();

        if (cards.length === 0) {
            showToast(
                "No courses to export",
                "There are no course records available."
            );

            return;
        }

        const headers = [
            "Code",
            "Name",
            "Semester",
            "Status",
            "Instructor",
            "Description",
            "Students",
            "Documents"
        ];

        const csvRows = [
            headers.join(","),
            ...cards.map((card) => {
                const values = [
                    card.dataset.courseCode || "",
                    card.dataset.courseName || "",
                    card.dataset.courseSemester || "",
                    card.dataset.courseStatus || "",
                    card.dataset.courseInstructor || "",
                    card.dataset.courseDescription || "",
                    card.dataset.courseStudents || "0",
                    card.dataset.courseDocuments || "0"
                ];

                return values
                    .map((value) =>
                        `"${String(value).replaceAll(
                            '"',
                            '""'
                        )}"`
                    )
                    .join(",");
            })
        ];

        const blob = new Blob(
            [csvRows.join("\n")],
            {
                type:
                    "text/csv;charset=utf-8;"
            }
        );

        const url =
            URL.createObjectURL(blob);

        const link =
            document.createElement("a");

        link.href = url;
        link.download =
            "studymate-courses.csv";

        document.body.appendChild(link);
        link.click();
        link.remove();

        URL.revokeObjectURL(url);

        showToast(
            "Courses exported",
            "The course list was downloaded as a CSV file."
        );
    }

    openCourseModalButton?.addEventListener(
        "click",
        () => openCourseModal()
    );

    closeCourseModalButton?.addEventListener(
        "click",
        closeCourseModal
    );

    cancelCourseModalButton?.addEventListener(
        "click",
        closeCourseModal
    );

    courseModalOverlay?.addEventListener(
        "click",
        closeCourseModal
    );

    searchInput?.addEventListener(
        "input",
        filterCourses
    );

    semesterFilter?.addEventListener(
        "change",
        filterCourses
    );

    statusFilter?.addEventListener(
        "change",
        filterCourses
    );

    exportButton?.addEventListener(
        "click",
        exportCourses
    );

    courseForm?.addEventListener(
        "submit",
        (event) => {
            event.preventDefault();

            const code =
                codeInput?.value
                    .trim()
                    .toUpperCase();

            const name =
                nameInput?.value.trim();

            const semester =
                semesterInput?.value;

            const status =
                statusInput?.value;

            const instructor =
                instructorInput?.value.trim();

            const description =
                descriptionInput?.value.trim();

            const students =
                studentsInput?.value || "0";

            const documents =
                documentsInput?.value || "0";

            if (
                !code ||
                !name ||
                !semester ||
                !status ||
                !instructor ||
                !description
            ) {
                showToast(
                    "Missing information",
                    "Complete all course fields."
                );

                return;
            }

            if (
                Number(students) < 0 ||
                Number(documents) < 0
            ) {
                showToast(
                    "Invalid number",
                    "Counts cannot be negative."
                );

                return;
            }

            if (
                courseCodeExists(
                    code,
                    editingCard
                )
            ) {
                showToast(
                    "Course code already exists",
                    "Use a different course code."
                );

                return;
            }

            const courseData = {
                code,
                name,
                semester,
                status,
                instructor,
                description,
                students,
                documents
            };

            if (editingCard) {
                updateCourseCard(
                    editingCard,
                    courseData
                );

                showToast(
                    "Course updated",
                    `"${name}" was updated successfully.`
                );
            } else {
                const card =
                    buildCourseCard(courseData);

                courseGrid?.prepend(card);

                showToast(
                    "Course created",
                    `"${name}" was added successfully.`
                );
            }

            closeCourseModal();

            refreshIcons();
            updateStatistics();
            filterCourses();
        }
    );

    document.addEventListener(
        "click",
        (event) => {
            const editMenuButton =
                event.target.closest(
                    ".edit-admin-course-action"
                );

            const renameButton =
                event.target.closest(
                    ".rename-admin-course-action"
                );

            const duplicateButton =
                event.target.closest(
                    ".duplicate-admin-course-action"
                );

            const toggleButton =
                event.target.closest(
                    ".toggle-admin-course-action"
                );

            const deleteButton =
                event.target.closest(
                    ".delete-admin-course-action"
                );

            const viewButton =
                event.target.closest(
                    ".admin-course-view-button"
                );

            const editCardButton =
                event.target.closest(
                    ".admin-course-edit-button"
                );

            const action =
                editMenuButton ||
                renameButton ||
                duplicateButton ||
                toggleButton ||
                deleteButton ||
                viewButton ||
                editCardButton;

            if (!action) {
                return;
            }

            const card =
                action.closest(
                    ".admin-course-card"
                );

            if (!card) {
                return;
            }

            if (
                editMenuButton ||
                editCardButton
            ) {
                openCourseModal(card);
                return;
            }

            if (renameButton) {
                renameCourse(card);
                return;
            }

            if (duplicateButton) {
                duplicateCourse(card);
                return;
            }

            if (toggleButton) {
                toggleCourseStatus(card);
                return;
            }

            if (deleteButton) {
                deleteCourse(card);
                return;
            }

            if (viewButton) {
                viewCourse(card);
            }
        }
    );

    document.addEventListener(
        "keydown",
        (event) => {
            if (
                event.key === "Escape" &&
                courseModal?.classList.contains(
                    "is-open"
                )
            ) {
                closeCourseModal();
            }
        }
    );

    updateStatistics();
    filterCourses();
    refreshIcons();
});