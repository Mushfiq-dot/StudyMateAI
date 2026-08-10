document.addEventListener("DOMContentLoaded", () => {

    const dateFilter =
        document.getElementById("reportDateRange");

    const courseFilter =
        document.getElementById("reportCourseFilter");

    const activityFilter =
        document.getElementById("reportActivityFilter");

    const exportButton =
        document.getElementById("exportReportButton");

    const refreshButton =
        document.getElementById("refreshReportsButton");

    const activityList =
        document.getElementById("reportActivityList");

    const emptyState =
        document.getElementById("reportActivityEmptyState");

    const courseCards =
        document.querySelectorAll(
            ".admin-report-course-item"
        );

    const activityCards =
        document.querySelectorAll(
            ".admin-report-activity"
        );

    const reportCourseCount =
        document.getElementById("reportCourseCount");

    const newUsers =
        document.getElementById("reportNewUsers");

    const courseActivity =
        document.getElementById("reportCourseActivity");

    const documents =
        document.getElementById("reportDocuments");

    const quizzes =
        document.getElementById("reportQuizzes");

    function showToast(title, message) {

        if (window.showCrudToast) {

            window.showCrudToast(title, message);

        } else {

            alert(title + "\n\n" + message);

        }

    }

    function filterReports() {

        const selectedCourse =
            courseFilter.value;

        const selectedType =
            activityFilter.value;

        let visibleActivities = 0;
        let visibleCourses = 0;

        activityCards.forEach((card) => {

            const type =
                card.dataset.reportType;

            const course =
                card.dataset.reportCourse;

            const matchesType =
                selectedType === "all" ||
                selectedType === type;

            const matchesCourse =
                selectedCourse === "all" ||
                selectedCourse === course ||
                course === "all";

            const show =
                matchesType &&
                matchesCourse;

            card.classList.toggle(
                "is-hidden",
                !show
            );

            if (show) {

                visibleActivities++;

            }

        });

        courseCards.forEach((card) => {

            const course =
                card.dataset.reportCourse;

            const show =
                selectedCourse === "all" ||
                selectedCourse === course;

            card.classList.toggle(
                "is-hidden",
                !show
            );

            if (show) {

                visibleCourses++;

            }

        });

        reportCourseCount.textContent =
            `${visibleCourses} ${
                visibleCourses === 1
                    ? "course"
                    : "courses"
            }`;

        emptyState.hidden =
            visibleActivities !== 0;

    }

    function updateSummaryCards() {

        const range =
            dateFilter.value;

        if (range === "7") {

            newUsers.textContent = "38";
            courseActivity.textContent = "146";
            documents.textContent = "59";
            quizzes.textContent = "88";

        }

        else if (range === "30") {

            newUsers.textContent = "142";
            courseActivity.textContent = "684";
            documents.textContent = "327";
            quizzes.textContent = "491";

        }

        else if (range === "90") {

            newUsers.textContent = "431";
            courseActivity.textContent = "1790";
            documents.textContent = "924";
            quizzes.textContent = "1288";

        }

        else {

            newUsers.textContent = "1824";
            courseActivity.textContent = "6240";
            documents.textContent = "3120";
            quizzes.textContent = "4875";

        }

    }

    function exportCSV() {

        const rows = [];

        rows.push([
            "Metric",
            "Value"
        ]);

        rows.push([
            "New Users",
            newUsers.textContent
        ]);

        rows.push([
            "Course Activity",
            courseActivity.textContent
        ]);

        rows.push([
            "Documents",
            documents.textContent
        ]);

        rows.push([
            "Quizzes",
            quizzes.textContent
        ]);

        const csv =
            rows
                .map(row => row.join(","))
                .join("\n");

        const blob =
            new Blob(
                [csv],
                {
                    type:
                        "text/csv"
                }
            );

        const url =
            URL.createObjectURL(blob);

        const link =
            document.createElement("a");

        link.href = url;

        link.download =
            "studymate-report.csv";

        document.body.appendChild(link);

        link.click();

        link.remove();

        URL.revokeObjectURL(url);

        showToast(
            "Report exported",
            "CSV report downloaded successfully."
        );

    }

    function refreshDashboard() {

        refreshButton.classList.add(
            "is-loading"
        );

        showToast(
            "Refreshing",
            "Loading latest report data..."
        );

        setTimeout(() => {

            refreshButton.classList.remove(
                "is-loading"
            );

            updateSummaryCards();

            filterReports();

            showToast(
                "Updated",
                "Reports refreshed successfully."
            );

        }, 1200);

    }

    exportButton?.addEventListener(
        "click",
        exportCSV
    );

    refreshButton?.addEventListener(
        "click",
        refreshDashboard
    );

    dateFilter?.addEventListener(
        "change",
        updateSummaryCards
    );

    dateFilter?.addEventListener(
        "change",
        () => {

            showToast(
                "Date range updated",
                "Dashboard statistics have been refreshed."
            );

        }
    );

    courseFilter?.addEventListener(
        "change",
        filterReports
    );

    activityFilter?.addEventListener(
        "change",
        filterReports
    );

    filterReports();

    updateSummaryCards();

    window.lucide?.createIcons();

});