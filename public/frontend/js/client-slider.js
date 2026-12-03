(function () {
    function initClientSlider() {
        // আগের স্লাইডার লুপ বা অবজারভার থাকলে পরিষ্কার করা
        if (typeof window._clientSliderCleanup === "function") {
            window._clientSliderCleanup();
        }

        const slider = document.querySelector("#clientSlider");
        const track = document.querySelector("#clientTrack");
        const group = document.querySelector("#clientGroup");

        if (!slider || !track || !group) return;

        // আগে ক্লোন করা থাকলে বাদ দেওয়া
        track.querySelectorAll('[data-cloned="true"]').forEach((el) => el.remove());

        const clone = group.cloneNode(true);
        clone.removeAttribute("id");
        clone.setAttribute("aria-hidden", "true");
        clone.setAttribute("data-cloned", "true");
        track.appendChild(clone);

        const originals = [...group.querySelectorAll(".client-card")];
        const copies = [...clone.querySelectorAll(".client-card")];
        const cards = [...originals, ...copies];

        cards.forEach((card, i) => {
            card.dataset.index = String(i % originals.length);
            if (i >= originals.length) card.tabIndex = -1;
        });

        let position = 0;
        let lastTime = 0;
        let distance = 0;
        let hovered = false;
        let touched = false;
        let selected = -1;
        let rafId = null;
        let destroyed = false;

        const speed = 35;
        const motion = window.matchMedia("(prefers-reduced-motion: reduce)");

        function resize() {
            const gap = parseFloat(getComputedStyle(track).columnGap) || parseFloat(getComputedStyle(track).gap) || 0;
            distance = group.getBoundingClientRect().width + gap;
            if (distance > 0) {
                position %= distance;
            }
        }

        function animate(time) {
            if (destroyed) return;

            const delta = Math.min((time - (lastTime || time)) / 1000, 0.05);
            lastTime = time;

            if (
                !hovered &&
                !touched &&
                !motion.matches &&
                !slider.querySelector(":focus-visible") &&
                distance > 0
            ) {
                position = (position + speed * delta) % distance;
                track.style.transform = `translate3d(${-position}px, 0, 0)`;
            }

            rafId = requestAnimationFrame(animate);
        }

        function onPointerEnter(e) {
            if (e.pointerType === "mouse") hovered = true;
        }

        function onPointerLeave() {
            hovered = false;
        }

        function onPointerDown() {
            touched = true;
        }

        function onPointerRelease() {
            touched = false;
        }

        function toggle(card) {
            const index = Number(card.dataset.index);
            selected = selected === index ? -1 : index;

            cards.forEach((item) => {
                const active = Number(item.dataset.index) === selected;
                const logo = item.querySelector(".client-logo");

                item.setAttribute("aria-pressed", String(active));

                logo?.classList.toggle("grayscale", !active);
                logo?.classList.toggle("opacity-60", !active);
                logo?.classList.toggle("grayscale-0", active);
                logo?.classList.toggle("opacity-100", active);
            });
        }

        function onClick(e) {
            const card = e.target.closest(".client-card");
            if (card) toggle(card);
        }

        function onKeyDown(e) {
            const card = e.target.closest(".client-card");
            if (card && !e.repeat && (e.key === "Enter" || e.key === " ")) {
                e.preventDefault();
                toggle(card);
            }
        }

        slider.addEventListener("pointerenter", onPointerEnter);
        slider.addEventListener("pointerleave", onPointerLeave);
        slider.addEventListener("pointerdown", onPointerDown);
        window.addEventListener("pointerup", onPointerRelease);
        window.addEventListener("pointercancel", onPointerRelease);
        track.addEventListener("click", onClick);
        track.addEventListener("keydown", onKeyDown);

        const resizeObserver = new ResizeObserver(resize);
        resizeObserver.observe(group);

        resize();
        rafId = requestAnimationFrame(animate);

        window._clientSliderCleanup = function () {
            destroyed = true;
            if (rafId) cancelAnimationFrame(rafId);
            resizeObserver.disconnect();
            slider.removeEventListener("pointerenter", onPointerEnter);
            slider.removeEventListener("pointerleave", onPointerLeave);
            slider.removeEventListener("pointerdown", onPointerDown);
            window.removeEventListener("pointerup", onPointerRelease);
            window.removeEventListener("pointercancel", onPointerRelease);
            track.removeEventListener("click", onClick);
            track.removeEventListener("keydown", onKeyDown);
        };
    }

    window.initClientSlider = initClientSlider;

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initClientSlider);
    } else {
        initClientSlider();
    }
})();