function initJobDetailsModal() {
    const modal = document.getElementById("jobDetailsModal");
    const panel = document.getElementById("jobModalPanel");

    const viewButton = document.getElementById("viewJobDetails");
    const closeButton = document.getElementById("closeJobModal");
    const bottomClose = document.getElementById("modalCloseBottom");

    if (!modal || !panel || !viewButton || !closeButton) return;

    let previousFocus = null;
    let previousOverflow = "";

    function openModal() {
        previousFocus = document.activeElement;
        previousOverflow = document.body.style.overflow;

        modal.classList.remove("hidden");
        modal.classList.add("flex");

        document.body.style.overflow = "hidden";

        panel.classList.remove("animate__fadeInUp");
        void panel.offsetWidth;
        panel.classList.add("animate__fadeInUp");

        closeButton.focus();
    }

    function closeModal() {
        modal.classList.remove("flex");
        modal.classList.add("hidden");

        document.body.style.overflow = previousOverflow;

        if (previousFocus && typeof previousFocus.focus === "function") {
            previousFocus.focus();
        }
        previousFocus = null;
    }

    if (!viewButton.dataset.modalBound) {
        viewButton.dataset.modalBound = "true";
        viewButton.addEventListener("click", openModal);
    }

    if (!closeButton.dataset.modalBound) {
        closeButton.dataset.modalBound = "true";
        closeButton.addEventListener("click", closeModal);
    }

    if (bottomClose && !bottomClose.dataset.modalBound) {
        bottomClose.dataset.modalBound = "true";
        bottomClose.addEventListener("click", closeModal);
    }

    if (!modal.dataset.backdropBound) {
        modal.dataset.backdropBound = "true";
        modal.addEventListener("click", (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });
    }

    if (!document.body.dataset.jobModalKeyBound) {
        document.body.dataset.jobModalKeyBound = "true";
        document.addEventListener("keydown", (event) => {
            const activeModal = document.getElementById("jobDetailsModal");
            if (!activeModal || activeModal.classList.contains("hidden")) return;

            if (event.key === "Escape") {
                const closeBtn = document.getElementById("closeJobModal");
                closeBtn?.click();
                return;
            }

            if (event.key === "Tab") {
                const focusable = Array.from(
                    activeModal.querySelectorAll(
                        'a[href], button:not([disabled]), ' +
                        'input:not([disabled]), textarea:not([disabled]), ' +
                        'select:not([disabled]), [tabindex]:not([tabindex="-1"])'
                    )
                ).filter((element) => element.getClientRects().length);

                if (!focusable.length) return;

                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });
    }
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initJobDetailsModal);
} else {
    initJobDetailsModal();
}