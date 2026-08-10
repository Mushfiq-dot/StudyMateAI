document.addEventListener("DOMContentLoaded", () => {
    const userModal =
        document.getElementById("adminUserModal");

    const userModalOverlay =
        document.getElementById("adminUserModalOverlay");

    const openUserModalButton =
        document.getElementById("openUserModal");

    const closeUserModalButton =
        document.getElementById("closeAdminUserModal");

    const cancelUserModalButton =
        document.getElementById("cancelAdminUserModal");

    const userForm =
        document.getElementById("adminUserForm");

    const userModalTitle =
        document.getElementById("adminUserModalTitle");

    const userModalDescription =
        document.getElementById("adminUserModalDescription");

    const userSubmitText =
        document.getElementById("adminUserSubmitText");

    const nameInput =
        document.getElementById("adminUserName");

    const emailInput =
        document.getElementById("adminUserEmail");

    const roleInput =
        document.getElementById("adminUserRole");

    const statusInput =
        document.getElementById("adminUserStatus");

    const userTable =
        document.getElementById("adminUsersTable");

    const searchInput =
        document.getElementById("adminUserSearch");

    const roleFilter =
        document.getElementById("adminRoleFilter");

    const statusFilter =
        document.getElementById("adminStatusFilter");

    const resultCount =
        document.getElementById("adminUserResultCount");

    const emptyState =
        document.getElementById("adminUsersEmptyState");

    const totalUsers =
        document.getElementById("totalAdminUsers");

    const activeUsers =
        document.getElementById("activeAdminUsers");

    const pendingUsers =
        document.getElementById("pendingAdminUsers");

    const suspendedUsers =
        document.getElementById("suspendedAdminUsers");

    const exportButton =
        document.getElementById("exportUsersButton");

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

    function getInitials(name) {
        return String(name)
            .trim()
            .split(/\s+/)
            .filter(Boolean)
            .slice(0, 2)
            .map((part) =>
                part.charAt(0).toUpperCase()
            )
            .join("") || "U";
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
            userTable?.querySelectorAll("tr") || []
        );
    }

    function updateStatistics() {
        const rows = getRows();

        const activeCount =
            rows.filter(
                (row) =>
                    row.dataset.userStatus ===
                    "active"
            ).length;

        const pendingCount =
            rows.filter(
                (row) =>
                    row.dataset.userStatus ===
                    "pending"
            ).length;

        const suspendedCount =
            rows.filter(
                (row) =>
                    row.dataset.userStatus ===
                    "suspended"
            ).length;

        if (totalUsers) {
            totalUsers.textContent =
                rows.length;
        }

        if (activeUsers) {
            activeUsers.textContent =
                activeCount;
        }

        if (pendingUsers) {
            pendingUsers.textContent =
                pendingCount;
        }

        if (suspendedUsers) {
            suspendedUsers.textContent =
                suspendedCount;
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
                        ? "user"
                        : "users"
                }`;
        }

        if (emptyState) {
            emptyState.hidden =
                visibleRows.length !== 0;
        }
    }

    function resetUserModal() {
        userForm?.reset();

        editingRow = null;

        if (userModalTitle) {
            userModalTitle.textContent =
                "Add a new user";
        }

        if (userModalDescription) {
            userModalDescription.textContent =
                "Create a frontend user record.";
        }

        if (userSubmitText) {
            userSubmitText.textContent =
                "Save user";
        }

        if (roleInput) {
            roleInput.value = "student";
        }

        if (statusInput) {
            statusInput.value = "active";
        }
    }

    function openUserModal(row = null) {
        resetUserModal();

        if (row) {
            editingRow = row;

            if (userModalTitle) {
                userModalTitle.textContent =
                    "Edit user";
            }

            if (userModalDescription) {
                userModalDescription.textContent =
                    "Update the selected user information.";
            }

            if (userSubmitText) {
                userSubmitText.textContent =
                    "Update user";
            }

            if (nameInput) {
                nameInput.value =
                    row.dataset.userName || "";
            }

            if (emailInput) {
                emailInput.value =
                    row.dataset.userEmail || "";
            }

            if (roleInput) {
                roleInput.value =
                    row.dataset.userRole ||
                    "student";
            }

            if (statusInput) {
                statusInput.value =
                    row.dataset.userStatus ||
                    "active";
            }
        }

        userModal?.classList.add("is-open");

        document.body.classList.add(
            "admin-user-modal-open"
        );

        window.setTimeout(() => {
            nameInput?.focus();
        }, 100);
    }

    function closeUserModal() {
        userModal?.classList.remove("is-open");

        document.body.classList.remove(
            "admin-user-modal-open"
        );

        resetUserModal();
    }

    function buildUserRow({
        name,
        email,
        role,
        status,
        joined = "Today",
        lastActive = "Now"
    }) {
        const row =
            document.createElement("tr");

        row.dataset.userName = name;
        row.dataset.userEmail = email;
        row.dataset.userRole = role;
        row.dataset.userStatus = status;

        row.innerHTML = `
            <td>
                <div class="admin-user">
                    <span class="admin-user-avatar">
                        ${escapeHTML(
                            getInitials(name)
                        )}
                    </span>

                    <div>
                        <strong>
                            ${escapeHTML(name)}
                        </strong>

                        <small>
                            ${escapeHTML(email)}
                        </small>
                    </div>
                </div>
            </td>

            <td>
                <span
                    class="admin-role-badge ${escapeHTML(
                        role
                    )}"
                >
                    ${escapeHTML(
                        capitalize(role)
                    )}
                </span>
            </td>

            <td>
                <span
                    class="admin-status ${escapeHTML(
                        status
                    )}"
                >
                    ${escapeHTML(
                        capitalize(status)
                    )}
                </span>
            </td>

            <td>
                ${escapeHTML(joined)}
            </td>

            <td>
                ${escapeHTML(lastActive)}
            </td>

            <td>
                <div class="crud-action-wrap">

                    <button
                        type="button"
                        class="crud-action-trigger"
                        aria-label="User actions"
                    >
                        <i data-lucide="ellipsis"></i>
                    </button>

                    <div class="crud-action-menu">

                        <button
                            type="button"
                            class="edit-admin-user-action"
                        >
                            <i data-lucide="pencil"></i>
                            Edit user
                        </button>

                        <button
                            type="button"
                            class="toggle-admin-user-action"
                        >
                            <i data-lucide="shield-check"></i>
                            Change status
                        </button>

                        <button
                            type="button"
                            class="duplicate-admin-user-action"
                        >
                            <i data-lucide="copy"></i>
                            Duplicate
                        </button>

                        <button
                            type="button"
                            class="delete-admin-user-action danger"
                        >
                            <i data-lucide="trash-2"></i>
                            Delete user
                        </button>

                    </div>
                </div>
            </td>
        `;

        return row;
    }

    function updateUserRow(
        row,
        {
            name,
            email,
            role,
            status
        }
    ) {
        row.dataset.userName = name;
        row.dataset.userEmail = email;
        row.dataset.userRole = role;
        row.dataset.userStatus = status;

        const avatar =
            row.querySelector(
                ".admin-user-avatar"
            );

        const nameElement =
            row.querySelector(
                ".admin-user strong"
            );

        const emailElement =
            row.querySelector(
                ".admin-user small"
            );

        const roleElement =
            row.querySelector(
                ".admin-role-badge"
            );

        const statusElement =
            row.querySelector(
                ".admin-status"
            );

        if (avatar) {
            avatar.textContent =
                getInitials(name);
        }

        if (nameElement) {
            nameElement.textContent =
                name;
        }

        if (emailElement) {
            emailElement.textContent =
                email;
        }

        if (roleElement) {
            roleElement.className =
                `admin-role-badge ${role}`;

            roleElement.textContent =
                capitalize(role);
        }

        if (statusElement) {
            statusElement.className =
                `admin-status ${status}`;

            statusElement.textContent =
                capitalize(status);
        }
    }

    function emailAlreadyExists(
        email,
        ignoredRow = null
    ) {
        return getRows().some((row) => {
            if (row === ignoredRow) {
                return false;
            }

            return (
                row.dataset.userEmail
                    ?.toLowerCase() ===
                email.toLowerCase()
            );
        });
    }

    function filterUsers() {
        const searchValue =
            searchInput?.value
                .trim()
                .toLowerCase() || "";

        const selectedRole =
            roleFilter?.value || "all";

        const selectedStatus =
            statusFilter?.value || "all";

        getRows().forEach((row) => {
            const name =
                row.dataset.userName
                    ?.toLowerCase() || "";

            const email =
                row.dataset.userEmail
                    ?.toLowerCase() || "";

            const role =
                row.dataset.userRole || "";

            const status =
                row.dataset.userStatus || "";

            const matchesSearch =
                name.includes(searchValue) ||
                email.includes(searchValue);

            const matchesRole =
                selectedRole === "all" ||
                selectedRole === role;

            const matchesStatus =
                selectedStatus === "all" ||
                selectedStatus === status;

            row.classList.toggle(
                "is-hidden",
                !(
                    matchesSearch &&
                    matchesRole &&
                    matchesStatus
                )
            );
        });

        updateVisibleCount();
    }

    function duplicateUser(row) {
        const oldName =
            row.dataset.userName ||
            "User";

        const oldEmail =
            row.dataset.userEmail ||
            "user@example.com";

        const emailParts =
            oldEmail.split("@");

        const duplicateEmail =
            emailParts.length === 2
                ? `${emailParts[0]}+copy${Date.now()}@${emailParts[1]}`
                : `copy${Date.now()}@example.com`;

        const copy = buildUserRow({
            name: `${oldName} Copy`,
            email: duplicateEmail,
            role:
                row.dataset.userRole ||
                "student",
            status:
                row.dataset.userStatus ||
                "active",
            joined: "Today",
            lastActive: "Never"
        });

        userTable?.prepend(copy);

        refreshIcons();
        updateStatistics();
        filterUsers();

        showToast(
            "User duplicated",
            "A copy of the user was created successfully."
        );
    }

    function toggleUserStatus(row) {
        const currentStatus =
            row.dataset.userStatus ||
            "active";

        const nextStatus =
            currentStatus === "active"
                ? "suspended"
                : "active";

        row.dataset.userStatus =
            nextStatus;

        const statusElement =
            row.querySelector(
                ".admin-status"
            );

        if (statusElement) {
            statusElement.className =
                `admin-status ${nextStatus}`;

            statusElement.textContent =
                capitalize(nextStatus);
        }

        updateStatistics();
        filterUsers();

        showToast(
            "Status updated",
            `User status changed to ${capitalize(
                nextStatus
            )}.`
        );
    }

    function deleteUser(row) {
        const name =
            row.dataset.userName ||
            "this user";

        const removeUser = () => {
            row.remove();

            updateStatistics();
            filterUsers();

            showToast(
                "User deleted",
                `"${name}" was removed successfully.`
            );
        };

        if (
            typeof window.openCrudConfirm ===
            "function"
        ) {
            window.openCrudConfirm({
                titleText:
                    "Delete this user?",

                messageText:
                    `Are you sure you want to delete "${name}"?`,

                buttonText:
                    "Delete user",

                callback:
                    removeUser
            });

            return;
        }

        if (
            window.confirm(
                `Delete "${name}"?`
            )
        ) {
            removeUser();
        }
    }

    function exportUsers() {
        const rows = getRows();

        if (rows.length === 0) {
            showToast(
                "No users to export",
                "There are no user records available."
            );

            return;
        }

        const headers = [
            "Name",
            "Email",
            "Role",
            "Status"
        ];

        const csvRows = [
            headers.join(","),
            ...rows.map((row) => {
                const values = [
                    row.dataset.userName || "",
                    row.dataset.userEmail || "",
                    row.dataset.userRole || "",
                    row.dataset.userStatus || ""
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
            "studymate-users.csv";

        document.body.appendChild(link);
        link.click();
        link.remove();

        URL.revokeObjectURL(url);

        showToast(
            "Users exported",
            "The user list was downloaded as a CSV file."
        );
    }

    openUserModalButton?.addEventListener(
        "click",
        () => openUserModal()
    );

    closeUserModalButton?.addEventListener(
        "click",
        closeUserModal
    );

    cancelUserModalButton?.addEventListener(
        "click",
        closeUserModal
    );

    userModalOverlay?.addEventListener(
        "click",
        closeUserModal
    );

    searchInput?.addEventListener(
        "input",
        filterUsers
    );

    roleFilter?.addEventListener(
        "change",
        filterUsers
    );

    statusFilter?.addEventListener(
        "change",
        filterUsers
    );

    exportButton?.addEventListener(
        "click",
        exportUsers
    );

    userForm?.addEventListener(
        "submit",
        (event) => {
            event.preventDefault();

            const name =
                nameInput?.value.trim();

            const email =
                emailInput?.value
                    .trim()
                    .toLowerCase();

            const role =
                roleInput?.value;

            const status =
                statusInput?.value;

            if (
                !name ||
                !email ||
                !role ||
                !status
            ) {
                showToast(
                    "Missing information",
                    "Complete all user fields."
                );

                return;
            }

            if (
                emailAlreadyExists(
                    email,
                    editingRow
                )
            ) {
                showToast(
                    "Email already exists",
                    "Use a different email address."
                );

                return;
            }

            const userData = {
                name,
                email,
                role,
                status
            };

            if (editingRow) {
                updateUserRow(
                    editingRow,
                    userData
                );

                showToast(
                    "User updated",
                    `"${name}" was updated successfully.`
                );
            } else {
                const row =
                    buildUserRow({
                        ...userData,
                        joined: "Today",
                        lastActive: "Never"
                    });

                userTable?.prepend(row);

                showToast(
                    "User created",
                    `"${name}" was added successfully.`
                );
            }

            closeUserModal();

            refreshIcons();
            updateStatistics();
            filterUsers();
        }
    );

    document.addEventListener(
        "click",
        (event) => {
            const editButton =
                event.target.closest(
                    ".edit-admin-user-action"
                );

            const toggleButton =
                event.target.closest(
                    ".toggle-admin-user-action"
                );

            const duplicateButton =
                event.target.closest(
                    ".duplicate-admin-user-action"
                );

            const deleteButton =
                event.target.closest(
                    ".delete-admin-user-action"
                );

            if (editButton) {
                const row =
                    editButton.closest("tr");

                if (row) {
                    openUserModal(row);
                }

                return;
            }

            if (toggleButton) {
                const row =
                    toggleButton.closest("tr");

                if (row) {
                    toggleUserStatus(row);
                }

                return;
            }

            if (duplicateButton) {
                const row =
                    duplicateButton.closest("tr");

                if (row) {
                    duplicateUser(row);
                }

                return;
            }

            if (deleteButton) {
                const row =
                    deleteButton.closest("tr");

                if (row) {
                    deleteUser(row);
                }
            }
        }
    );

    document.addEventListener(
        "keydown",
        (event) => {
            if (
                event.key === "Escape" &&
                userModal?.classList.contains(
                    "is-open"
                )
            ) {
                closeUserModal();
            }
        }
    );

    updateStatistics();
    filterUsers();
    refreshIcons();
});