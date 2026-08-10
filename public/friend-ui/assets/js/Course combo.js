/*
 * Turns a text input and hidden value into a searchable course dropdown.
 *
 * Requires:
 * window.STUDYMATE_COURSES
 */

function createCourseCombo({
    wrapId,
    inputId,
    hiddenId,
    includeAllOption = false,
}) {
    const wrap = document.getElementById(wrapId);
    const input = document.getElementById(inputId);
    const hidden = document.getElementById(hiddenId);

    if (!wrap || !input || !hidden) {
        console.warn("Course combo could not be initialized:", {
            wrapId,
            inputId,
            hiddenId,
        });

        return null;
    }

    const list = wrap.querySelector(".course-combo-list");
    const toggleButton = wrap.querySelector(".course-combo-toggle");

    if (!list) {
        console.warn(`Missing .course-combo-list inside #${wrapId}`);
        return null;
    }

    const MAX_RESULTS = 50;
    const MAX_LIST_HEIGHT = 260;
    const MIN_LIST_HEIGHT = 100;
    const LIST_GAP = 6;

    const courses = Array.isArray(window.STUDYMATE_COURSES)
        ? window.STUDYMATE_COURSES
        : [];

    const options = includeAllOption
        ? ["All courses", ...courses]
        : [...courses];

    const STOPWORDS = new Set([
        "the",
        "a",
        "an",
        "of",
        "in",
        "for",
        "and",
        "to",
        "on",
        "with",
    ]);

    /*
     * Move the dropdown outside the modal so it cannot be clipped
     * by overflow-y: auto or overflow: hidden.
     */
    if (list.parentElement !== document.body) {
        document.body.appendChild(list);
    }

    const isOpen = () => {
        return wrap.classList.contains("is-open");
    };

    const selectedLabel = () => {
        if (!hidden.value) {
            return "";
        }

        if (includeAllOption && hidden.value === "all") {
            return "All courses";
        }

        return hidden.value;
    };

    const setValue = (label) => {
        const safeLabel = label || "";

        input.value = safeLabel;

        hidden.value =
            includeAllOption && safeLabel === "All courses"
                ? "all"
                : safeLabel;

        hidden.dispatchEvent(
            new Event("change", {
                bubbles: true,
            })
        );
    };

    const findMatches = (query) => {
        const normalizedQuery = query.trim().toLowerCase();

        if (!normalizedQuery) {
            return options;
        }

        const tokens = normalizedQuery
            .split(/\s+/)
            .filter(Boolean);

        const meaningfulTokens = tokens.filter(
            (token) => !STOPWORDS.has(token)
        );

        const searchTokens =
            meaningfulTokens.length > 0
                ? meaningfulTokens
                : tokens;

        return options.filter((label) => {
            const normalizedLabel = label.toLowerCase();

            return searchTokens.every((token) =>
                normalizedLabel.includes(token)
            );
        });
    };

    const closeList = ({ restoreValue = true } = {}) => {
        wrap.classList.remove("is-open");
        list.classList.remove("is-open");

        if (restoreValue) {
            input.value = selectedLabel();
        }
    };

    const chooseOption = (label) => {
        setValue(label);
        closeList();
    };

    const renderList = (query = "") => {
        const allMatches = findMatches(query);
        const matches = allMatches.slice(0, MAX_RESULTS);

        list.innerHTML = "";

        if (matches.length === 0) {
            const emptyMessage = document.createElement("div");

            emptyMessage.className =
                "course-combo-option is-empty";

            emptyMessage.textContent = "No matching courses";

            list.appendChild(emptyMessage);
            return;
        }

        matches.forEach((label) => {
            const option = document.createElement("div");

            option.className = "course-combo-option";
            option.textContent = label;
            option.setAttribute("role", "option");

            option.addEventListener("mousedown", (event) => {
                /*
                 * Prevent the input from losing focus before
                 * the selection is processed.
                 */
                event.preventDefault();
                chooseOption(label);
            });

            list.appendChild(option);
        });

        if (allMatches.length > MAX_RESULTS) {
            const resultHint = document.createElement("div");

            resultHint.className =
                "course-combo-option is-empty";

            resultHint.textContent =
                `Showing ${MAX_RESULTS} of ${allMatches.length}. ` +
                "Keep typing to narrow the results.";

            list.appendChild(resultHint);
        }
    };

    const positionList = () => {
        const inputRect = input.getBoundingClientRect();

        const spaceBelow =
            window.innerHeight -
            inputRect.bottom -
            LIST_GAP;

        const spaceAbove =
            inputRect.top -
            LIST_GAP;

        const openAbove =
            spaceBelow < 160 &&
            spaceAbove > spaceBelow;

        const availableSpace = openAbove
            ? spaceAbove
            : spaceBelow;

        const listHeight = Math.max(
            MIN_LIST_HEIGHT,
            Math.min(MAX_LIST_HEIGHT, availableSpace)
        );

        list.style.left = `${inputRect.left}px`;
        list.style.width = `${inputRect.width}px`;
        list.style.maxHeight = `${listHeight}px`;

        if (openAbove) {
            list.style.top = "auto";
            list.style.bottom =
                `${window.innerHeight - inputRect.top + LIST_GAP}px`;
        } else {
            list.style.bottom = "auto";
            list.style.top =
                `${inputRect.bottom + LIST_GAP}px`;
        }
    };

    const openList = () => {
        const query =
            input.value === selectedLabel()
                ? ""
                : input.value;

        renderList(query);

        wrap.classList.add("is-open");
        list.classList.add("is-open");

        /*
         * Position after display:block is applied so dimensions
         * can be calculated correctly.
         */
        requestAnimationFrame(positionList);
    };

    input.addEventListener("focus", openList);

    input.addEventListener("click", () => {
        if (!isOpen()) {
            openList();
        }
    });

    input.addEventListener("input", () => {
        renderList(input.value);

        wrap.classList.add("is-open");
        list.classList.add("is-open");

        requestAnimationFrame(positionList);
    });

    input.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            event.preventDefault();

            closeList();
            input.blur();
            return;
        }

        if (event.key === "Enter") {
            event.preventDefault();

            const firstOption = list.querySelector(
                ".course-combo-option:not(.is-empty)"
            );

            if (firstOption) {
                chooseOption(firstOption.textContent);
                input.blur();
            }

            return;
        }

        if (event.key === "ArrowDown" && !isOpen()) {
            event.preventDefault();
            openList();
        }
    });

    toggleButton?.addEventListener("mousedown", (event) => {
        event.preventDefault();
        event.stopPropagation();

        if (isOpen()) {
            closeList();
            input.blur();
        } else {
            input.focus();
            openList();
        }
    });

    document.addEventListener("mousedown", (event) => {
        const clickedInsideInput = wrap.contains(event.target);
        const clickedInsideList = list.contains(event.target);

        if (!clickedInsideInput && !clickedInsideList) {
            closeList();
        }
    });

    /*
     * Reposition while scrolling inside either the page
     * or the modal. Capture mode is necessary because
     * scroll events do not bubble.
     */
    window.addEventListener(
        "scroll",
        () => {
            if (isOpen()) {
                positionList();
            }
        },
        true
    );

    window.addEventListener("resize", () => {
        if (isOpen()) {
            positionList();
        }
    });

    return {
        reset() {
            hidden.value = includeAllOption ? "all" : "";
            input.value = selectedLabel();
            closeList();
        },

        setSelection(label) {
            setValue(label || "");
        },

        open() {
            input.focus();
            openList();
        },

        close() {
            closeList();
        },
    };
}