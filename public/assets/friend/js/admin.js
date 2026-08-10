document.addEventListener("DOMContentLoaded", () => {
    const quickModal =
        document.getElementById("adminQuickModal");

    const quickOverlay =
        document.getElementById("adminQuickOverlay");

    const openQuickModalButton =
        document.getElementById("openAdminQuickModal");

    const closeQuickModalButton =
        document.getElementById("closeAdminQuickModal");

    const refreshButton =
        document.getElementById("refreshAdminDashboard");

    const userCount =
        document.getElementById("adminUserCount");

    function showToast(title, message) {
        window.showCrudToast?.(title, message);
    }

    function refreshIcons() {
        window.lucide?.createIcons();
    }

    function openQuickModal() {
        quickModal?.classList.add("is-open");
        document.body.classList.add("admin-modal-open");
    }

    function closeQuickModal() {
        quickModal?.classList.remove("is-open");
        document.body.classList.remove("admin-modal-open");
    }

    function editUser(row) {
        const currentName =
            row.dataset.userName || "";

        const newName =
            window.prompt(
                "Edit user name:",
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
                "User name cannot be empty."
            );

            return;
        }

        row.dataset.userName =
            cleanName;

        const userNameElement =
            row.querySelector(
                ".admin-user strong"
            );

        if (userNameElement) {
            userNameElement.textContent =
                cleanName;
        }

        const avatar =
            row.querySelector(
                ".admin-user-avatar"
            );

        if (avatar) {
            const initials = cleanName
                .split(" ")
                .filter(Boolean)
                .slice(0, 2)
                .map((part) =>
                    part.charAt(0).toUpperCase()
                )
                .join("");

            avatar.textContent =
                initials || "U";
        }

        showToast(
            "User updated",
            `"${cleanName}" was updated successfully.`
        );
    }

    function toggleUserStatus(row) {
        const status =
            row.querySelector(
                ".admin-status"
            );

        if (!status) {
            return;
        }

        if (
            status.classList.contains("active")
        ) {
            status.className =
                "admin-status suspended";

            status.textContent =
                "Suspended";
        } else {
            status.className =
                "admin-status active";

            status.textContent =
                "Active";
        }

        showToast(
            "Status updated",
            "The user status was changed successfully."
        );
    }

    function updateVisibleUserCount() {
        if (!userCount) {
            return;
        }

        const visibleRows =
            document.querySelectorAll(
                "#adminRecentUsers tr"
            ).length;

        userCount.textContent =
            visibleRows.toLocaleString();
    }

    function deleteUser(row) {
        const name =
            row.dataset.userName ||
            "this user";

        const removeUser = () => {
            row.remove();
            updateVisibleUserCount();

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

    function simulateRefresh() {
        if (!refreshButton) {
            return;
        }

        refreshButton.classList.add(
            "is-loading"
        );

        refreshButton.disabled = true;

        window.setTimeout(() => {
            refreshButton.classList.remove(
                "is-loading"
            );

            refreshButton.disabled = false;

            showToast(
                "Dashboard refreshed",
                "The latest frontend demo data is displayed."
            );
        }, 700);
    }

    openQuickModalButton?.addEventListener(
        "click",
        openQuickModal
    );

    closeQuickModalButton?.addEventListener(
        "click",
        closeQuickModal
    );

    quickOverlay?.addEventListener(
        "click",
        closeQuickModal
    );

    refreshButton?.addEventListener(
        "click",
        simulateRefresh
    );

    document.addEventListener(
        "click",
        (event) => {
            const editButton =
                event.target.closest(
                    ".admin-edit-user"
                );

            const toggleButton =
                event.target.closest(
                    ".admin-toggle-user"
                );

            const deleteButton =
                event.target.closest(
                    ".admin-delete-user"
                );

            if (editButton) {
                const row =
                    editButton.closest("tr");

                if (row) {
                    editUser(row);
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
                quickModal?.classList.contains(
                    "is-open"
                )
            ) {
                closeQuickModal();
            }
        }
    );

    refreshIcons();
});