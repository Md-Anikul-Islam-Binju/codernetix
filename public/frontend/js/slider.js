
document.addEventListener("DOMContentLoaded", () => {

    const slider = document.getElementById("heroSlider");

    if (!slider) return;

    const slides = [...slider.querySelectorAll(".hero-slide")];
    const dots = [...slider.querySelectorAll(".hero-dot")];

    const prev = document.getElementById("heroPrev");
    const next = document.getElementById("heroNext");

    if (slides.length < 2) return;

    let current = 0;
    let interval = null;

    const duration = 6000;

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    );

    // ================= SHOW SLIDE =================
    function showSlide(index) {

        current = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {

            const active = i === current;

            slide.classList.toggle("opacity-100", active);
            slide.classList.toggle("opacity-0", !active);

            slide.classList.toggle("pointer-events-none", !active);
            slide.classList.toggle("z-10", active);
            slide.classList.toggle("z-0", !active);

            slide.setAttribute("aria-hidden", String(!active));
            slide.inert = !active;

            const content = slide.querySelector(".hero-animate");

            if (content) {

                content.classList.remove(
                    "animate__animated",
                    "animate__fadeInUp"
                );

                if (active && !reducedMotion.matches) {
                    void content.offsetWidth;

                    content.classList.add(
                        "animate__animated",
                        "animate__fadeInUp"
                    );
                }
            }
        });

        dots.forEach((dot, i) => {

            const active = i === current;

            dot.classList.toggle("w-10", active);
            dot.classList.toggle("w-5", !active);

            dot.classList.toggle("bg-[#41BA7E]", active);
            dot.classList.toggle("bg-white/40", !active);

            dot.setAttribute("aria-current", String(active));
        });
    }


    // ================= AUTO SLIDE =================
    function startSlider() {

        stopSlider();

        if (reducedMotion.matches) return;

        interval = window.setInterval(() => {
            showSlide(current + 1);
        }, duration);
    }

    function stopSlider() {

        if (interval !== null) {
            clearInterval(interval);
            interval = null;
        }
    }

    // ================= NAVIGATION =================
    prev?.addEventListener("click", () => {
        showSlide(current - 1);
        startSlider();
    });

    next?.addEventListener("click", () => {
        showSlide(current + 1);
        startSlider();
    });

    dots.forEach((dot, index) => {
        dot.addEventListener("click", () => {
            showSlide(index);
            startSlider();
        });
    });

    // Pause slider when hovering or focusing
    slider.addEventListener("mouseenter", stopSlider);
    slider.addEventListener("mouseleave", startSlider);

    slider.addEventListener("focusin", stopSlider);

    slider.addEventListener("focusout", event => {
        if (!slider.contains(event.relatedTarget)) {
            startSlider();
        }
    });

    // Pause while browser tab is inactive
    document.addEventListener("visibilitychange", () => {
        if (document.hidden) {
            stopSlider();
        } else {
            startSlider();
        }
    });

    reducedMotion.addEventListener("change", () => {
        if (reducedMotion.matches) {
            stopSlider();
        } else {
            startSlider();
        }
    });

    // ================= INITIALIZE =================
    showSlide(0);
    startSlider();

});
