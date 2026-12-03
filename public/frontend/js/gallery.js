
document.addEventListener("DOMContentLoaded", () => {

    const items = [...document.querySelectorAll(".gallery-item")];

    const lightbox = document.getElementById("galleryLightbox");
    const image = document.getElementById("galleryLightboxImage");
    const caption = document.getElementById("galleryLightboxCaption");

    const closeBtn = document.getElementById("galleryClose");
    const prevBtn = document.getElementById("galleryPrev");
    const nextBtn = document.getElementById("galleryNext");

    if (!items.length || !lightbox || !image || !caption ||
        !closeBtn || !prevBtn || !nextBtn) return;

    let currentIndex = 0;
    let lastFocused = null;
    let previousOverflow = "";

    function showImage(index) {
        currentIndex = (index + items.length) % items.length;

        const selected = items[currentIndex].querySelector("img");

        image.src = selected.currentSrc || selected.src;
        image.alt = selected.alt;
        caption.textContent = selected.alt;
    }

    function openLightbox(index) {
        lastFocused = document.activeElement;
        previousOverflow = document.body.style.overflow;

        showImage(index);

        lightbox.classList.remove("hidden");
        lightbox.classList.add("flex");
        lightbox.setAttribute("aria-hidden", "false");

        document.body.style.overflow = "hidden";
        closeBtn.focus();
    }

    function closeLightbox() {
        lightbox.classList.remove("flex");
        lightbox.classList.add("hidden");
        lightbox.setAttribute("aria-hidden", "true");

        document.body.style.overflow = previousOverflow;
        image.removeAttribute("src");

        lastFocused?.focus();
    }

    items.forEach((item, index) => {
        item.addEventListener("click", () => openLightbox(index));
    });

    closeBtn.addEventListener("click", closeLightbox);
    prevBtn.addEventListener("click", () => showImage(currentIndex - 1));
    nextBtn.addEventListener("click", () => showImage(currentIndex + 1));

    lightbox.addEventListener("click", (event) => {
        if (event.target === lightbox) closeLightbox();
    });

    document.addEventListener("keydown", (event) => {
        if (lightbox.classList.contains("hidden")) return;

        if (event.key === "Escape") {
            closeLightbox();
        } else if (event.key === "ArrowLeft") {
            showImage(currentIndex - 1);
        } else if (event.key === "ArrowRight") {
            showImage(currentIndex + 1);
        } else if (event.key === "Tab") {
            const controls = [closeBtn, prevBtn, nextBtn];
            const activeIndex = controls.indexOf(document.activeElement);
            const direction = event.shiftKey ? -1 : 1;

            event.preventDefault();

            controls[
                (activeIndex + direction + controls.length) %
                controls.length
            ].focus();
        }
    });

});
