document.addEventListener("DOMContentLoaded", () => {
    const navigationItems =
        document.querySelectorAll(".settings-nav-item");

    const sections =
        document.querySelectorAll(".settings-section");

    const saveButton =
        document.getElementById("saveSettingsButton");

    const toast =
        document.getElementById("settingsToast");

    const themeOptions =
        document.querySelectorAll('input[name="theme"]');

    const compactLayout =
        document.getElementById("compactLayout");

    const reduceMotion =
        document.getElementById("reduceMotion");

    let toastTimer;

    function openSection(sectionId) {
        navigationItems.forEach((item) => {
            const isActive =
                item.dataset.section === sectionId;

            item.classList.toggle("active", isActive);
        });

        sections.forEach((section) => {
            const isActive =
                section.id === sectionId;

            section.classList.toggle("active", isActive);
        });
    }

    function showToast(message) {
        if (!toast) return;

        const text = toast.querySelector("span");

        if (text) {
            text.textContent = message;
        }

        toast.classList.add("show");

        window.clearTimeout(toastTimer);

        toastTimer = window.setTimeout(() => {
            toast.classList.remove("show");
        }, 2500);
    }

    function applyTheme(theme) {
        document.body.classList.remove(
            "settings-dark-mode"
        );

        if (theme === "dark") {
            document.body.classList.add(
                "settings-dark-mode"
            );
        }

        if (theme === "system") {
            const prefersDark =
                window.matchMedia(
                    "(prefers-color-scheme: dark)"
                ).matches;

            if (prefersDark) {
                document.body.classList.add(
                    "settings-dark-mode"
                );
            }
        }

        document
            .querySelectorAll(".theme-option")
            .forEach((option) => {
                const input =
                    option.querySelector(
                        'input[name="theme"]'
                    );

                option.classList.toggle(
                    "active",
                    input?.checked === true
                );
            });
    }

    navigationItems.forEach((item) => {
        item.addEventListener("click", () => {
            const sectionId =
                item.dataset.section;

            if (sectionId) {
                openSection(sectionId);
            }
        });
    });

    themeOptions.forEach((option) => {
        option.addEventListener("change", () => {
            applyTheme(option.value);
        });
    });

    compactLayout?.addEventListener(
        "change",
        () => {
            document.body.classList.toggle(
                "settings-compact",
                compactLayout.checked
            );
        }
    );

    reduceMotion?.addEventListener(
        "change",
        () => {
            document.body.classList.toggle(
                "settings-reduce-motion",
                reduceMotion.checked
            );
        }
    );

    saveButton?.addEventListener("click", () => {
        showToast(
            "Settings saved successfully."
        );
    });

    const selectedTheme =
        document.querySelector(
            'input[name="theme"]:checked'
        );

    if (selectedTheme) {
        applyTheme(selectedTheme.value);
    }
});
