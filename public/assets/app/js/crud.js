document.addEventListener("DOMContentLoaded", () => {

    const modal = document.getElementById("crudConfirmModal");
    const confirmButton = document.getElementById("crudConfirmButton");

    const title = document.getElementById("crudConfirmTitle");
    const message = document.getElementById("crudConfirmMessage");

    const toast = document.getElementById("crudToast");
    const toastTitle = document.getElementById("crudToastTitle");
    const toastMessage = document.getElementById("crudToastMessage");

    let confirmCallback = null;
    let toastTimer = null;

    /* ==========================
       CONFIRM MODAL
    ========================== */

    window.openCrudConfirm = function ({
        titleText = "Delete item?",
        messageText = "This action cannot be undone.",
        buttonText = "Delete",
        callback = null
    }) {

        if (!modal) return;

        title.textContent = titleText;
        message.textContent = messageText;
        confirmButton.textContent = buttonText;

        confirmCallback = callback;

        modal.classList.add("show");
        document.body.classList.add("crud-modal-open");
    };

    function closeCrudModal() {

        modal.classList.remove("show");
        document.body.classList.remove("crud-modal-open");

        confirmCallback = null;

    }

    confirmButton?.addEventListener("click", () => {

        if (typeof confirmCallback === "function") {
            confirmCallback();
        }

        closeCrudModal();

    });

    document
        .querySelectorAll("[data-crud-close]")
        .forEach(button => {

            button.addEventListener("click", closeCrudModal);

        });

    /* ==========================
       TOAST
    ========================== */

    window.showCrudToast = function (

        heading = "Success",
        text = "Action completed successfully."

    ) {

        if (!toast) return;

        toastTitle.textContent = heading;
        toastMessage.textContent = text;

        toast.classList.add("show");

        clearTimeout(toastTimer);

        toastTimer = setTimeout(() => {

            toast.classList.remove("show");

        }, 2500);

    };

    /* ==========================
       ACTION MENUS
    ========================== */

    document.addEventListener("click", (event) => {

        const trigger = event.target.closest(".crud-action-trigger");

        if (trigger) {

            const wrapper = trigger.closest(".crud-action-wrap");

            const menu = wrapper.querySelector(".crud-action-menu");

            document
                .querySelectorAll(".crud-action-menu.show")
                .forEach(item => {

                    if (item !== menu) {
                        item.classList.remove("show");
                    }

                });

            menu.classList.toggle("show");

            return;
        }

        document
            .querySelectorAll(".crud-action-menu.show")
            .forEach(menu => {

                if (!menu.contains(event.target)) {

                    menu.classList.remove("show");

                }

            });

    });

});