document.addEventListener("DOMContentLoaded", () => {
    const contentModal =
        document.getElementById("adminContentModal");

    const contentModalOverlay =
        document.getElementById("adminContentModalOverlay");

    const openContentModalButton =
        document.getElementById("openAdminContentModal");

    const closeContentModalButton =
        document.getElementById("closeAdminContentModal");

    const cancelContentModalButton =
        document.getElementById("cancelAdminContentModal");

    const contentForm =
        document.getElementById("adminContentForm");

    const contentModalTitle =
        document.getElementById("adminContentModalTitle");

    const contentModalDescription =
        document.getElementById("adminContentModalDescription");

    const contentSubmitText =
        document.getElementById("adminContentSubmitText");

    const titleInput =
        document.getElementById("adminContentTitle");

    const courseInput =
        document.getElementById("adminContentCourse");

    const uploaderInput =
        document.getElementById("adminContentUploader");

    const typeInput =
        document.getElementById("adminContentType");

    const statusInput =
        document.getElementById("adminContentStatus");

    const sizeInput =
        document.getElementById("adminContentSize");

    const descriptionInput =
        document.getElementById("adminContentDescription");

    const contentTable =
        document.getElementById("adminContentTable");

    const searchInput =
        document.getElementById("adminContentSearch");

    const typeFilter =
        document.getElementById("adminContentTypeFilter");

    const courseFilter =
        document.getElementById("adminContentCourseFilter");

    const statusFilter =
        document.getElementById("adminContentStatusFilter");

    const resultCount =
        document.getElementById("adminContentResultCount");

    const emptyState =
        document.getElementById("adminContentEmptyState");

    const totalContent =
        document.getElementById("totalAdminContent");

    const approvedContent =
        document.getElementById("approvedAdminContent");

    const processingContent =
        document.getElementById("processingAdminContent");

    const rejectedContent =
        document.getElementById("rejectedAdminContent");

    const exportButton =
        document.getElementById("exportContentButton");

    let editingRow = null;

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
        const text =
            String(value).toLowerCase();

        return (
            text.charAt(0).toUpperCase() +
            text.slice(1)
        );
    }

    function getRows() {
        return Array.from(
            contentTable?.querySelectorAll("tr") || []
        );
    }

    function getFileLabel(type) {
        const labels = {
            pdf: "PDF",
            docx: "DOCX",
            slides: "PPT"
        };

        return labels[type] || "FILE";
    }

    function updateStatistics() {
        const rows = getRows();

        const approvedCount =
            rows.filter(
                (row) =>
                    row.dataset.contentStatus ===
                    "approved"
            ).length;

        const processingCount =
            rows.filter(
                (row) =>
                    row.dataset.contentStatus ===
                    "processing"
            ).length;

        const rejectedCount =
            rows.filter(
                (row) =>
                    row.dataset.contentStatus ===
                    "rejected"
            ).length;

        if (totalContent) {
            totalContent.textContent =
                rows.length;
        }

        if (approvedContent) {
            approvedContent.textContent =
                approvedCount;
        }

        if (processingContent) {
            processingContent.textContent =
                processingCount;
        }

        if (rejectedContent) {
            rejectedContent.textContent =
                rejectedCount;
        }
    }

    function updateVisibleCount() {
        const visibleRows =
            getRows().filter(
                (row) =>
                    !row.classList.contains(
                        "is-hidden"
                    )
            );

        if (resultCount) {
            resultCount.textContent =
                `${visibleRows.length} ${
                    visibleRows.length === 1
                        ? "item"
                        : "items"
                }`;
        }

        if (emptyState) {
            emptyState.hidden =
                visibleRows.length !== 0;
        }
    }

    function resetContentModal() {
        contentForm?.reset();

        editingRow = null;

        if (contentModalTitle) {
            contentModalTitle.textContent =
                "Add new content";
        }

        if (contentModalDescription) {
            contentModalDescription.textContent =
                "Create a frontend content record.";
        }

        if (contentSubmitText) {
            contentSubmitText.textContent =
                "Save content";
        }

        if (typeInput) {
            typeInput.value = "pdf";
        }

        if (statusInput) {
            statusInput.value =
                "approved";
        }
    }

    function openContentModal(row = null) {
        resetContentModal();

        if (row) {
            editingRow = row;

            if (contentModalTitle) {
                contentModalTitle.textContent =
                    "Edit content";
            }

            if (contentModalDescription) {
                contentModalDescription.textContent =
                    "Update the selected content information.";
            }

            if (contentSubmitText) {
                contentSubmitText.textContent =
                    "Update content";
            }

            titleInput.value =
                row.dataset.contentTitle || "";

            courseInput.value =
                row.dataset.contentCourse || "";

            uploaderInput.value =
                row.dataset.contentUploader || "";

            typeInput.value =
                row.dataset.contentType || "pdf";

            statusInput.value =
                row.dataset.contentStatus ||
                "approved";

            sizeInput.value =
                row.dataset.contentSize || "";

            descriptionInput.value =
                row.dataset.contentDescription ||
                "";
        }

        contentModal?.classList.add(
            "is-open"
        );

        document.body.classList.add(
            "admin-content-modal-open"
        );

        window.setTimeout(() => {
            titleInput?.focus();
        }, 100);
    }

    function closeContentModal() {
        contentModal?.classList.remove(
            "is-open"
        );

        document.body.classList.remove(
            "admin-content-modal-open"
        );

        resetContentModal();
    }

    function buildActionMenu() {
        return `
            <div class="crud-action-wrap">

                <button
                    type="button"
                    class="crud-action-trigger"
                    aria-label="Content actions"
                >
                    <i data-lucide="ellipsis"></i>
                </button>

                <div class="crud-action-menu">

                    <button
                        type="button"
                        class="view-admin-content-action"
                    >
                        <i data-lucide="eye"></i>
                        View details
                    </button>

                    <button
                        type="button"
                        class="edit-admin-content-action"
                    >
                        <i data-lucide="pencil"></i>
                        Edit details
                    </button>

                    <button
                        type="button"
                        class="rename-admin-content-action"
                    >
                        <i data-lucide="type"></i>
                        Rename
                    </button>

                    <button
                        type="button"
                        class="approve-admin-content-action"
                    >
                        <i data-lucide="circle-check"></i>
                        Approve
                    </button>

                    <button
                        type="button"
                        class="reject-admin-content-action"
                    >
                        <i data-lucide="circle-x"></i>
                        Reject
                    </button>

                    <button
                        type="button"
                        class="duplicate-admin-content-action"
                    >
                        <i data-lucide="copy"></i>
                        Duplicate
                    </button>

                    <button
                        type="button"
                        class="download-admin-content-action"
                    >
                        <i data-lucide="download"></i>
                        Download
                    </button>

                    <button
                        type="button"
                        class="delete-admin-content-action danger"
                    >
                        <i data-lucide="trash-2"></i>
                        Delete
                    </button>

                </div>

            </div>
        `;
    }

    function buildContentRow({
        title,
        course,
        uploader,
        type,
        status,
        size,
        description,
        uploaded = "Today"
    }) {
        const row =
            document.createElement("tr");

        row.dataset.contentTitle =
            title;

        row.dataset.contentCourse =
            course;

        row.dataset.contentUploader =
            uploader;

        row.dataset.contentType =
            type;

        row.dataset.contentStatus =
            status;

        row.dataset.contentSize =
            size;

        row.dataset.contentDescription =
            description;

        row.innerHTML = `
            <td>
                <div class="admin-content-item">

                    <span
                        class="admin-content-file ${escapeHTML(
                            type
                        )}"
                    >
                        ${escapeHTML(
                            getFileLabel(type)
                        )}
                    </span>

                    <div>
                        <strong>
                            ${escapeHTML(title)}
                        </strong>

                        <small>
                            ${escapeHTML(size)}
                        </small>
                    </div>

                </div>
            </td>

            <td>
                ${escapeHTML(course)}
            </td>

            <td>
                ${escapeHTML(uploader)}
            </td>

            <td>
                <span
                    class="admin-content-type ${escapeHTML(
                        type
                    )}"
                >
                    ${escapeHTML(
                        type === "slides"
                            ? "Slides"
                            : type.toUpperCase()
                    )}
                </span>
            </td>

            <td>
                <span
                    class="admin-content-status ${escapeHTML(
                        status
                    )}"
                >
                    ${escapeHTML(
                        capitalize(status)
                    )}
                </span>
            </td>

            <td>
                ${escapeHTML(uploaded)}
            </td>

            <td>
                ${buildActionMenu()}
            </td>
        `;

        return row;
    }

    function updateContentRow(
        row,
        {
            title,
            course,
            uploader,
            type,
            status,
            size,
            description
        }
    ) {
        row.dataset.contentTitle =
            title;

        row.dataset.contentCourse =
            course;

        row.dataset.contentUploader =
            uploader;

        row.dataset.contentType =
            type;

        row.dataset.contentStatus =
            status;

        row.dataset.contentSize =
            size;

        row.dataset.contentDescription =
            description;

        const fileBadge =
            row.querySelector(
                ".admin-content-file"
            );

        const titleElement =
            row.querySelector(
                ".admin-content-item strong"
            );

        const sizeElement =
            row.querySelector(
                ".admin-content-item small"
            );

        const courseCell =
            row.children[1];

        const uploaderCell =
            row.children[2];

        const typeBadge =
            row.querySelector(
                ".admin-content-type"
            );

        const statusBadge =
            row.querySelector(
                ".admin-content-status"
            );

        if (fileBadge) {
            fileBadge.className =
                `admin-content-file ${type}`;

            fileBadge.textContent =
                getFileLabel(type);
        }

        if (titleElement) {
            titleElement.textContent =
                title;
        }

        if (sizeElement) {
            sizeElement.textContent =
                size;
        }

        if (courseCell) {
            courseCell.textContent =
                course;
        }

        if (uploaderCell) {
            uploaderCell.textContent =
                uploader;
        }

        if (typeBadge) {
            typeBadge.className =
                `admin-content-type ${type}`;

            typeBadge.textContent =
                type === "slides"
                    ? "Slides"
                    : type.toUpperCase();
        }

        if (statusBadge) {
            statusBadge.className =
                `admin-content-status ${status}`;

            statusBadge.textContent =
                capitalize(status);
        }

        refreshIcons();
    }

    function filterContent() {
        const searchValue =
            searchInput?.value
                .trim()
                .toLowerCase() || "";

        const selectedType =
            typeFilter?.value || "all";

        const selectedCourse =
            courseFilter?.value || "all";

        const selectedStatus =
            statusFilter?.value || "all";

        getRows().forEach((row) => {
            const title =
                row.dataset.contentTitle
                    ?.toLowerCase() || "";

            const course =
                row.dataset.contentCourse
                    ?.toLowerCase() || "";

            const uploader =
                row.dataset.contentUploader
                    ?.toLowerCase() || "";

            const type =
                row.dataset.contentType || "";

            const status =
                row.dataset.contentStatus || "";

            const matchesSearch =
                title.includes(searchValue) ||
                course.includes(searchValue) ||
                uploader.includes(searchValue);

            const matchesType =
                selectedType === "all" ||
                selectedType === type;

            const matchesCourse =
                selectedCourse === "all" ||
                selectedCourse.toLowerCase() ===
                    course;

            const matchesStatus =
                selectedStatus === "all" ||
                selectedStatus === status;

            row.classList.toggle(
                "is-hidden",
                !(
                    matchesSearch &&
                    matchesType &&
                    matchesCourse &&
                    matchesStatus
                )
            );
        });

        updateVisibleCount();
    }

    function renameContent(row) {
        const currentTitle =
            row.dataset.contentTitle || "";

        const newTitle =
            window.prompt(
                "Enter the new content title:",
                currentTitle
            );

        if (newTitle === null) {
            return;
        }

        const cleanTitle =
            newTitle.trim();

        if (!cleanTitle) {
            showToast(
                "Invalid title",
                "Content title cannot be empty."
            );

            return;
        }

        row.dataset.contentTitle =
            cleanTitle;

        const heading =
            row.querySelector(
                ".admin-content-item strong"
            );

        if (heading) {
            heading.textContent =
                cleanTitle;
        }

        filterContent();

        showToast(
            "Content renamed",
            `"${cleanTitle}" was renamed successfully.`
        );
    }

    function updateContentStatus(
        row,
        status
    ) {
        row.dataset.contentStatus =
            status;

        const statusBadge =
            row.querySelector(
                ".admin-content-status"
            );

        if (statusBadge) {
            statusBadge.className =
                `admin-content-status ${status}`;

            statusBadge.textContent =
                capitalize(status);
        }

        updateStatistics();
        filterContent();

        showToast(
            `Content ${capitalize(status)}`,
            `The content status changed to ${capitalize(
                status
            )}.`
        );
    }

    function duplicateContent(row) {
        const copy = buildContentRow({
            title:
                `${row.dataset.contentTitle || "Content"} Copy`,

            course:
                row.dataset.contentCourse ||
                "Software Engineering",

            uploader:
                row.dataset.contentUploader ||
                "Unknown user",

            type:
                row.dataset.contentType ||
                "pdf",

            status:
                row.dataset.contentStatus ||
                "processing",

            size:
                row.dataset.contentSize ||
                "0 MB",

            description:
                row.dataset.contentDescription ||
                "No description.",

            uploaded:
                "Today"
        });

        contentTable?.prepend(copy);

        refreshIcons();
        updateStatistics();
        filterContent();

        showToast(
            "Content duplicated",
            "A copy of the content was created successfully."
        );
    }

    function viewContent(row) {
        const title =
            row.dataset.contentTitle ||
            "Selected content";

        const course =
            row.dataset.contentCourse ||
            "No course";

        const uploader =
            row.dataset.contentUploader ||
            "Unknown";

        const description =
            row.dataset.contentDescription ||
            "No description available.";

        showToast(
            title,
            `${course} · Uploaded by ${uploader}. ${description}`
        );
    }

    function downloadContent(row) {
        const title =
            row.dataset.contentTitle ||
            "content";

        const type =
            row.dataset.contentType ||
            "txt";

        const description =
            row.dataset.contentDescription ||
            "Frontend-only content record.";

        const text = [
            `Title: ${title}`,
            `Course: ${row.dataset.contentCourse || ""}`,
            `Uploader: ${row.dataset.contentUploader || ""}`,
            `Type: ${type}`,
            `Status: ${row.dataset.contentStatus || ""}`,
            `Size: ${row.dataset.contentSize || ""}`,
            "",
            description
        ].join("\n");

        const blob =
            new Blob([text], {
                type: "text/plain;charset=utf-8"
            });

        const url =
            URL.createObjectURL(blob);

        const link =
            document.createElement("a");

        const safeName =
            title
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, "-")
                .replace(/^-|-$/g, "");

        link.href = url;
        link.download =
            `${safeName || "content"}.txt`;

        document.body.appendChild(link);
        link.click();
        link.remove();

        URL.revokeObjectURL(url);

        showToast(
            "Download started",
            `"${title}" was downloaded as a demo text file.`
        );
    }

    function deleteContent(row) {
        const title =
            row.dataset.contentTitle ||
            "this content";

        const removeContent = () => {
            row.remove();

            updateStatistics();
            filterContent();

            showToast(
                "Content deleted",
                `"${title}" was removed successfully.`
            );
        };

        if (
            typeof window.openCrudConfirm ===
            "function"
        ) {
            window.openCrudConfirm({
                titleText:
                    "Delete this content?",

                messageText:
                    `Are you sure you want to delete "${title}"?`,

                buttonText:
                    "Delete content",

                callback:
                    removeContent
            });

            return;
        }

        if (
            window.confirm(
                `Delete "${title}"?`
            )
        ) {
            removeContent();
        }
    }

    function exportContent() {
        const rows = getRows();

        if (rows.length === 0) {
            showToast(
                "No content to export",
                "There are no content records available."
            );

            return;
        }

        const headers = [
            "Title",
            "Course",
            "Uploader",
            "Type",
            "Status",
            "Size",
            "Description"
        ];

        const csvRows = [
            headers.join(","),
            ...rows.map((row) => {
                const values = [
                    row.dataset.contentTitle ||
                        "",

                    row.dataset.contentCourse ||
                        "",

                    row.dataset.contentUploader ||
                        "",

                    row.dataset.contentType ||
                        "",

                    row.dataset.contentStatus ||
                        "",

                    row.dataset.contentSize ||
                        "",

                    row.dataset
                        .contentDescription ||
                        ""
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

        const blob =
            new Blob(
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
            "studymate-content.csv";

        document.body.appendChild(link);
        link.click();
        link.remove();

        URL.revokeObjectURL(url);

        showToast(
            "Content exported",
            "The content list was downloaded as a CSV file."
        );
    }

    openContentModalButton?.addEventListener(
        "click",
        () => openContentModal()
    );

    closeContentModalButton?.addEventListener(
        "click",
        closeContentModal
    );

    cancelContentModalButton?.addEventListener(
        "click",
        closeContentModal
    );

    contentModalOverlay?.addEventListener(
        "click",
        closeContentModal
    );

    searchInput?.addEventListener(
        "input",
        filterContent
    );

    typeFilter?.addEventListener(
        "change",
        filterContent
    );

    courseFilter?.addEventListener(
        "change",
        filterContent
    );

    statusFilter?.addEventListener(
        "change",
        filterContent
    );

    exportButton?.addEventListener(
        "click",
        exportContent
    );

    contentForm?.addEventListener(
        "submit",
        (event) => {
            event.preventDefault();

            const title =
                titleInput?.value.trim();

            const course =
                courseInput?.value;

            const uploader =
                uploaderInput?.value.trim();

            const type =
                typeInput?.value;

            const status =
                statusInput?.value;

            const size =
                sizeInput?.value.trim();

            const description =
                descriptionInput?.value.trim();

            if (
                !title ||
                !course ||
                !uploader ||
                !type ||
                !status ||
                !size ||
                !description
            ) {
                showToast(
                    "Missing information",
                    "Complete all content fields."
                );

                return;
            }

            const contentData = {
                title,
                course,
                uploader,
                type,
                status,
                size,
                description
            };

            if (editingRow) {
                updateContentRow(
                    editingRow,
                    contentData
                );

                showToast(
                    "Content updated",
                    `"${title}" was updated successfully.`
                );
            } else {
                const row =
                    buildContentRow({
                        ...contentData,
                        uploaded: "Today"
                    });

                contentTable?.prepend(row);

                showToast(
                    "Content created",
                    `"${title}" was added successfully.`
                );
            }

            closeContentModal();

            refreshIcons();
            updateStatistics();
            filterContent();
        }
    );

    document.addEventListener(
        "click",
        (event) => {
            const viewButton =
                event.target.closest(
                    ".view-admin-content-action"
                );

            const editButton =
                event.target.closest(
                    ".edit-admin-content-action"
                );

            const renameButton =
                event.target.closest(
                    ".rename-admin-content-action"
                );

            const approveButton =
                event.target.closest(
                    ".approve-admin-content-action"
                );

            const rejectButton =
                event.target.closest(
                    ".reject-admin-content-action"
                );

            const duplicateButton =
                event.target.closest(
                    ".duplicate-admin-content-action"
                );

            const downloadButton =
                event.target.closest(
                    ".download-admin-content-action"
                );

            const deleteButton =
                event.target.closest(
                    ".delete-admin-content-action"
                );

            const action =
                viewButton ||
                editButton ||
                renameButton ||
                approveButton ||
                rejectButton ||
                duplicateButton ||
                downloadButton ||
                deleteButton;

            if (!action) {
                return;
            }

            const row =
                action.closest("tr");

            if (!row) {
                return;
            }

            if (viewButton) {
                viewContent(row);
                return;
            }

            if (editButton) {
                openContentModal(row);
                return;
            }

            if (renameButton) {
                renameContent(row);
                return;
            }

            if (approveButton) {
                updateContentStatus(
                    row,
                    "approved"
                );

                return;
            }

            if (rejectButton) {
                updateContentStatus(
                    row,
                    "rejected"
                );

                return;
            }

            if (duplicateButton) {
                duplicateContent(row);
                return;
            }

            if (downloadButton) {
                downloadContent(row);
                return;
            }

            if (deleteButton) {
                deleteContent(row);
            }
        }
    );

    document.addEventListener(
        "keydown",
        (event) => {
            if (
                event.key === "Escape" &&
                contentModal?.classList.contains(
                    "is-open"
                )
            ) {
                closeContentModal();
            }
        }
    );

    updateStatistics();
    filterContent();
    refreshIcons();
});