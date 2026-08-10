<div class="crud-modal" id="crudConfirmModal">

    <div
        class="crud-modal-overlay"
        data-crud-close
    ></div>

    <div class="crud-modal-card">

        <div class="crud-modal-icon danger">
            <i data-lucide="triangle-alert"></i>
        </div>

        <div class="crud-modal-content">

            <span class="crud-modal-label">
                Confirmation required
            </span>

            <h2 id="crudConfirmTitle">
                Delete this item?
            </h2>

            <p id="crudConfirmMessage">
                This action cannot be undone.
            </p>

        </div>
              
        <div class="crud-modal-actions">

            <button
                type="button"
                class="crud-cancel-button"
                data-crud-close
            >
                Cancel
            </button>

            <button
                type="button"
                class="crud-confirm-button"
                id="crudConfirmButton"
            >
                Delete
            </button>

        </div>

    </div>

</div>
