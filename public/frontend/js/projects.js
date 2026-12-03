(function () {
    function initProjects() {
        // আগের IntersectionObserver থাকলে ডিসকানেক্ট করা
        if (typeof window._projectsObserverCleanup === "function") {
            window._projectsObserverCleanup();
        }

        // 1. PROJECT DOOR ANIMATION
        const doors = document.querySelectorAll(".project-door");
        const hoverDevice = window.matchMedia("(hover: hover) and (pointer: fine)");

        doors.forEach((door) => {
            if (door.dataset.doorBound === "true") return;
            door.dataset.doorBound = "true";

            const left = door.querySelector(".project-door-left");
            const right = door.querySelector(".project-door-right");
            const title = door.querySelector(".project-door-title");

            let isOpen = false;

            function toggleDoor(open) {
                isOpen = open;

                left?.classList.toggle("-translate-x-full", open);
                right?.classList.toggle("translate-x-full", open);
                title?.classList.toggle("opacity-0", open);
                title?.classList.toggle("scale-90", open);

                door.setAttribute("aria-expanded", String(open));
            }

            // Desktop: Hover
            door.addEventListener("mouseenter", () => {
                if (hoverDevice.matches) toggleDoor(true);
            });

            door.addEventListener("mouseleave", () => {
                if (hoverDevice.matches) toggleDoor(false);
            });

            // Mobile: Touch / Click
            door.addEventListener("click", (event) => {
                if (event.target.closest("a")) return;

                if (!hoverDevice.matches) {
                    toggleDoor(!isOpen);
                }
            });

            // Keyboard: Enter / Space / Escape
            door.addEventListener("keydown", (event) => {
                if (event.target !== door) return;

                if (event.key === "Enter" || event.key === " ") {
                    event.preventDefault();
                    toggleDoor(!isOpen);
                }

                if (event.key === "Escape") {
                    toggleDoor(false);
                }
            });
        });

        // 2. ANIMATE.CSS SCROLL REVEAL
        const reveals = document.querySelectorAll(".project-reveal");
        let observer = null;

        if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
            reveals.forEach((el) => el.classList.remove("opacity-0"));
        } else if (reveals.length > 0) {
            observer = new IntersectionObserver(
                (entries, obs) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;

                        const el = entry.target;
                        el.classList.remove("opacity-0");
                        el.classList.add("animate__animated", "animate__fadeInUp");

                        obs.unobserve(el);
                    });
                },
                {
                    threshold: 0.08
                }
            );

            reveals.forEach((el) => observer.observe(el));
        }

        window._projectsObserverCleanup = function () {
            if (observer) observer.disconnect();
        };
    }

    window.initProjects = initProjects;

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initProjects);
    } else {
        initProjects();
    }
})();