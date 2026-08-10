document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("profileModal");

    const editButton = document.getElementById("editProfileButton");
    const closeButton = document.getElementById("closeProfileModal");
    const cancelButton = document.getElementById("cancelProfileModal");
    const overlay = document.getElementById("profileModalOverlay");

    const profileForm = document.getElementById("profileForm");
    const toast = document.getElementById("profileToast");

    let toastTimer;

    function openModal() {
        if (!modal) return;

        modal.classList.add("is-open");
        document.body.classList.add("profile-modal-open");
    }

    function closeModal() {
        if (!modal) return;

        modal.classList.remove("is-open");
        document.body.classList.remove("profile-modal-open");
    }

    function showToast(message) {
        if (!toast) return;

        const toastText = toast.querySelector("span");

        if (toastText) {
            toastText.textContent = message;
        }

        toast.classList.add("show");

        window.clearTimeout(toastTimer);

        toastTimer = window.setTimeout(() => {
            toast.classList.remove("show");
        }, 2500);
    }

    editButton?.addEventListener("click", openModal);
    closeButton?.addEventListener("click", closeModal);
    cancelButton?.addEventListener("click", closeModal);
    overlay?.addEventListener("click", closeModal);

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeModal();
        }
    });

    profileForm?.addEventListener("submit", (event) => {
        event.preventDefault();

        const name =
            document.getElementById("profileName")?.value.trim();

        const email =
            document.getElementById("profileEmail")?.value.trim();

        const university =
            document.getElementById("profileUniversity")?.value.trim();

        const department =
            document.getElementById("profileDepartment")?.value.trim();

        const studentId =
            document.getElementById("profileStudentId")?.value.trim();

        const semester =
            document.getElementById("profileSemester")?.value.trim();

        const summaryName =
            document.querySelector(".profile-summary-content h2");

        const summaryEmail =
            document.querySelector(".profile-email");

        if (summaryName && name) {
            summaryName.textContent = name;
        }

        if (summaryEmail && email) {
            summaryEmail.textContent = email;
        }

        const academicRows =
            document.querySelectorAll(".academic-list div");

        if (academicRows[0] && university) {
            academicRows[0].querySelector("strong").textContent =
                university;
        }

        if (academicRows[1] && department) {
            academicRows[1].querySelector("strong").textContent =
                department;
        }

        if (academicRows[2] && studentId) {
            academicRows[2].querySelector("strong").textContent =
                studentId;
        }

        if (academicRows[3] && semester) {
            academicRows[3].querySelector("strong").textContent =
                semester;
        }

        closeModal();

        showToast(
            "Profile updated successfully."
        );
    });
});
