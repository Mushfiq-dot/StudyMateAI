document.addEventListener("DOMContentLoaded", () => {
    const settingsForm =
        document.getElementById("adminSettingsForm");

    const resetButton =
        document.getElementById("resetAdminSettings");

    const clearDemoButton =
        document.getElementById("clearAdminDemoData");

    const adminNameInput =
        document.getElementById("adminFullName");

    const adminEmailInput =
        document.getElementById("adminEmail");

    const adminRoleInput =
        document.getElementById("adminDisplayRole");

    const adminTimezoneInput =
        document.getElementById("adminTimezone");

    const siteNameInput =
        document.getElementById("siteName");

    const supportEmailInput =
        document.getElementById("supportEmail");

    const defaultRoleInput =
        document.getElementById("defaultUserRole");

    const defaultStatusInput =
        document.getElementById("defaultAccountStatus");

    const siteDescriptionInput =
        document.getElementById("siteDescription");

    const maximumUploadSizeInput =
        document.getElementById("maximumUploadSize");

    const processingTimeoutInput =
        document.getElementById("processingTimeout");

    const registrationEnabledInput =
        document.getElementById("registrationEnabled");

    const aiTutorEnabledInput =
        document.getElementById("aiTutorEnabled");

    const quizGenerationEnabledInput =
        document.getElementById("quizGenerationEnabled");

    const flashcardGenerationEnabledInput =
        document.getElementById("flashcardGenerationEnabled");

    const maintenanceModeInput =
        document.getElementById("maintenanceMode");

    const defaultContentStatusInput =
        document.getElementById("defaultContentStatus");

    const requireContentApprovalInput =
        document.getElementById("requireContentApproval");

    const storageKey =
        "studymateAdminSettings";

    const defaultSettings = {
        adminFullName: "Raisa Zahin",
        adminEmail: "raisazahin1708@gmail.com",
        adminDisplayRole: "Super Administrator",
        adminTimezone: "Asia/Dhaka",

        siteName: "StudyMate",
        supportEmail: "support@studymate.local",
        defaultUserRole: "student",
        defaultAccountStatus: "pending",

        siteDescription:
            "AI-powered academic workspace for courses, documents, flashcards, quizzes, and guided study support.",

        maximumUploadSize: "20",
        processingTimeout: "15",

        allowedFileTypes: [
            "pdf",
            "docx",
            "slides"
        ],

        registrationEnabled: true,
        aiTutorEnabled: true,
        quizGenerationEnabled: true,
        flashcardGenerationEnabled: true,
        maintenanceMode: false,

        defaultContentStatus: "processing",
        requireContentApproval: true
    };

    function showToast(title, message) {
        window.showCrudToast?.(
            title,
            message
        );
    }

    function refreshIcons() {
        window.lucide?.createIcons();
    }

    function getAllowedFileTypes() {
        return Array.from(
            document.querySelectorAll(
                'input[name="allowedFileTypes[]"]:checked'
            )
        ).map((checkbox) =>
            checkbox.value
        );
    }

    function collectSettings() {
        return {
            adminFullName:
                adminNameInput?.value.trim() ||
                "",

            adminEmail:
                adminEmailInput?.value.trim() ||
                "",

            adminDisplayRole:
                adminRoleInput?.value.trim() ||
                "",

            adminTimezone:
                adminTimezoneInput?.value ||
                "Asia/Dhaka",

            siteName:
                siteNameInput?.value.trim() ||
                "",

            supportEmail:
                supportEmailInput?.value.trim() ||
                "",

            defaultUserRole:
                defaultRoleInput?.value ||
                "student",

            defaultAccountStatus:
                defaultStatusInput?.value ||
                "pending",

            siteDescription:
                siteDescriptionInput?.value.trim() ||
                "",

            maximumUploadSize:
                maximumUploadSizeInput?.value ||
                "20",

            processingTimeout:
                processingTimeoutInput?.value ||
                "15",

            allowedFileTypes:
                getAllowedFileTypes(),

            registrationEnabled:
                Boolean(
                    registrationEnabledInput
                        ?.checked
                ),

            aiTutorEnabled:
                Boolean(
                    aiTutorEnabledInput
                        ?.checked
                ),

            quizGenerationEnabled:
                Boolean(
                    quizGenerationEnabledInput
                        ?.checked
                ),

            flashcardGenerationEnabled:
                Boolean(
                    flashcardGenerationEnabledInput
                        ?.checked
                ),

            maintenanceMode:
                Boolean(
                    maintenanceModeInput
                        ?.checked
                ),

            defaultContentStatus:
                defaultContentStatusInput
                    ?.value ||
                "processing",

            requireContentApproval:
                Boolean(
                    requireContentApprovalInput
                        ?.checked
                )
        };
    }

    function setCheckbox(
        element,
        checked
    ) {
        if (element) {
            element.checked =
                Boolean(checked);
        }
    }

    function applySettings(settings) {
        if (adminNameInput) {
            adminNameInput.value =
                settings.adminFullName;
        }

        if (adminEmailInput) {
            adminEmailInput.value =
                settings.adminEmail;
        }

        if (adminRoleInput) {
            adminRoleInput.value =
                settings.adminDisplayRole;
        }

        if (adminTimezoneInput) {
            adminTimezoneInput.value =
                settings.adminTimezone;
        }

        if (siteNameInput) {
            siteNameInput.value =
                settings.siteName;
        }

        if (supportEmailInput) {
            supportEmailInput.value =
                settings.supportEmail;
        }

        if (defaultRoleInput) {
            defaultRoleInput.value =
                settings.defaultUserRole;
        }

        if (defaultStatusInput) {
            defaultStatusInput.value =
                settings.defaultAccountStatus;
        }

        if (siteDescriptionInput) {
            siteDescriptionInput.value =
                settings.siteDescription;
        }

        if (maximumUploadSizeInput) {
            maximumUploadSizeInput.value =
                settings.maximumUploadSize;
        }

        if (processingTimeoutInput) {
            processingTimeoutInput.value =
                settings.processingTimeout;
        }

        document
            .querySelectorAll(
                'input[name="allowedFileTypes[]"]'
            )
            .forEach((checkbox) => {
                checkbox.checked =
                    settings.allowedFileTypes
                        .includes(
                            checkbox.value
                        );
            });

        setCheckbox(
            registrationEnabledInput,
            settings.registrationEnabled
        );

        setCheckbox(
            aiTutorEnabledInput,
            settings.aiTutorEnabled
        );

        setCheckbox(
            quizGenerationEnabledInput,
            settings.quizGenerationEnabled
        );

        setCheckbox(
            flashcardGenerationEnabledInput,
            settings.flashcardGenerationEnabled
        );

        setCheckbox(
            maintenanceModeInput,
            settings.maintenanceMode
        );

        if (defaultContentStatusInput) {
            defaultContentStatusInput.value =
                settings.defaultContentStatus;
        }

        setCheckbox(
            requireContentApprovalInput,
            settings.requireContentApproval
        );

        settingsForm?.classList.remove(
            "is-dirty"
        );

        updateAdminProfilePreview();
    }

    function loadSavedSettings() {
        try {
            const savedValue =
                localStorage.getItem(
                    storageKey
                );

            if (!savedValue) {
                applySettings(
                    defaultSettings
                );

                return;
            }

            const savedSettings =
                JSON.parse(savedValue);

            applySettings({
                ...defaultSettings,
                ...savedSettings,

                allowedFileTypes:
                    Array.isArray(
                        savedSettings
                            .allowedFileTypes
                    )
                        ? savedSettings
                            .allowedFileTypes
                        : defaultSettings
                            .allowedFileTypes
            });
        } catch (error) {
            console.error(
                "Could not load admin settings:",
                error
            );

            applySettings(
                defaultSettings
            );

            showToast(
                "Settings restored",
                "Saved settings were invalid, so defaults were loaded."
            );
        }
    }

    function validateSettings(
        settings
    ) {
        if (
            !settings.adminFullName ||
            !settings.adminEmail ||
            !settings.adminDisplayRole
        ) {
            showToast(
                "Missing administrator details",
                "Complete all administrator fields."
            );

            return false;
        }

        if (
            !settings.siteName ||
            !settings.supportEmail
        ) {
            showToast(
                "Missing platform details",
                "Complete the site name and support email."
            );

            return false;
        }

        if (
            Number(
                settings.maximumUploadSize
            ) < 1
        ) {
            showToast(
                "Invalid upload limit",
                "Maximum upload size must be at least 1 MB."
            );

            return false;
        }

        if (
            Number(
                settings.processingTimeout
            ) < 1
        ) {
            showToast(
                "Invalid processing timeout",
                "Processing timeout must be at least one minute."
            );

            return false;
        }

        if (
            settings.allowedFileTypes
                .length === 0
        ) {
            showToast(
                "No file type selected",
                "Select at least one allowed file type."
            );

            return false;
        }

        return true;
    }

    function saveSettings() {
        const settings =
            collectSettings();

        if (
            !validateSettings(
                settings
            )
        ) {
            return;
        }

        try {
            localStorage.setItem(
                storageKey,
                JSON.stringify(
                    settings
                )
            );

            settingsForm?.classList.remove(
                "is-dirty"
            );

            updateAdminProfilePreview();

            showToast(
                "Settings saved",
                "Admin settings were saved in this browser."
            );
        } catch (error) {
            console.error(
                "Could not save admin settings:",
                error
            );

            showToast(
                "Save failed",
                "The browser could not save these settings."
            );
        }
    }

    function resetSettings() {
        const applyDefaults = () => {
            applySettings(
                defaultSettings
            );

            showToast(
                "Settings reset",
                "Default settings were restored. Save them to keep the changes."
            );
        };

        if (
            typeof window.openCrudConfirm ===
            "function"
        ) {
            window.openCrudConfirm({
                titleText:
                    "Reset admin settings?",

                messageText:
                    "All fields will return to their default values.",

                buttonText:
                    "Reset settings",

                callback:
                    applyDefaults
            });

            return;
        }

        if (
            window.confirm(
                "Reset all settings?"
            )
        ) {
            applyDefaults();
        }
    }

    function clearSavedSettings() {
        const clearData = () => {
            localStorage.removeItem(
                storageKey
            );

            applySettings(
                defaultSettings
            );

            showToast(
                "Demo settings cleared",
                "Saved browser settings were removed."
            );
        };

        if (
            typeof window.openCrudConfirm ===
            "function"
        ) {
            window.openCrudConfirm({
                titleText:
                    "Clear saved demo settings?",

                messageText:
                    "Saved admin settings will be deleted from this browser.",

                buttonText:
                    "Clear settings",

                callback:
                    clearData
            });

            return;
        }

        if (
            window.confirm(
                "Clear saved demo settings?"
            )
        ) {
            clearData();
        }
    }

    function updateAdminProfilePreview() {
        const name =
            adminNameInput?.value.trim() ||
            "Admin User";

        const role =
            adminRoleInput?.value.trim() ||
            "Administrator";

        const initials = name
            .split(/\s+/)
            .filter(Boolean)
            .slice(0, 2)
            .map((part) =>
                part
                    .charAt(0)
                    .toUpperCase()
            )
            .join("") || "AD";

        document
            .querySelectorAll(
                ".admin-settings-avatar, .admin-profile-avatar"
            )
            .forEach((avatar) => {
                avatar.textContent =
                    initials;
            });

        document
            .querySelectorAll(
                ".admin-profile-copy strong"
            )
            .forEach((element) => {
                element.textContent =
                    name;
            });

        document
            .querySelectorAll(
                ".admin-profile-copy small"
            )
            .forEach((element) => {
                element.textContent =
                    role;
            });
    }

    function markFormDirty() {
        settingsForm?.classList.add(
            "is-dirty"
        );
    }

    settingsForm?.addEventListener(
        "submit",
        (event) => {
            event.preventDefault();
            saveSettings();
        }
    );

    settingsForm?.addEventListener(
        "input",
        (event) => {
            markFormDirty();

            if (
                event.target ===
                    adminNameInput ||
                event.target ===
                    adminRoleInput
            ) {
                updateAdminProfilePreview();
            }
        }
    );

    settingsForm?.addEventListener(
        "change",
        markFormDirty
    );

    resetButton?.addEventListener(
        "click",
        resetSettings
    );

    clearDemoButton?.addEventListener(
        "click",
        clearSavedSettings
    );

    maintenanceModeInput?.addEventListener(
        "change",
        () => {
            if (
                maintenanceModeInput.checked
            ) {
                showToast(
                    "Maintenance mode enabled",
                    "Student access would be restricted after backend integration."
                );
            }
        }
    );

    registrationEnabledInput
        ?.addEventListener(
            "change",
            () => {
                const state =
                    registrationEnabledInput
                        .checked
                        ? "enabled"
                        : "disabled";

                showToast(
                    "Registration updated",
                    `User registration is now ${state} in the frontend settings.`
                );
            }
        );

    loadSavedSettings();
    refreshIcons();
});