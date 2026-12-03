// navbar
document.addEventListener("DOMContentLoaded", () => {
  const navbar = document.getElementById("navbar");
  const hero = document.getElementById("home");

  const navLinks = document.querySelectorAll(".nav-link");
  const mobileLinks = document.querySelectorAll(".mobile-link");

  const menuToggle = document.getElementById("menuToggle");
  const menuIcon = document.getElementById("menuIcon");
  const mobileMenu = document.getElementById("mobileMenu");

  const pagesToggle = document.getElementById("pagesToggle");
  const pagesIcon = document.getElementById("pagesIcon");
  const pagesMenu = document.getElementById("pagesMenu");

  if (!navbar || !menuToggle || !mobileMenu) return;

  let lastScrollY = window.scrollY;
  let menuOpen = false;

  // --------------------------------
  // NAVBAR BACKGROUND
  // --------------------------------

  function updateNavbar() {
    const currentScrollY = window.scrollY;

    // Top = Transparent, 10px Scroll = Black
    const isScrolled = currentScrollY > 10;
    const isAtTop = currentScrollY <= 10;

    if (isScrolled || menuOpen) {
      // Black Background
      navbar.classList.remove(
        "bg-transparent",
        "bg-white",
        "text-red-600",
        "border-white/20",
        "border-black/20",
      );

      navbar.classList.add(
        "bg-black",
        "text-white",
        "border-white/10",
        "shadow-lg",
      );
    } else {
      // Transparent Background
      navbar.classList.remove(
        "bg-black",
        "bg-white",
        "text-red-600",
        "border-white/10",
        "border-black/20",
        "shadow-lg",
      );

      navbar.classList.add("bg-transparent", "text-white", "border-white/20");
    }

    // Navbar Show / Hide Animation
    if (isAtTop || menuOpen) {
      navbar.classList.remove("-translate-y-full");
      navbar.classList.add("translate-y-0");
    } else if (currentScrollY > lastScrollY + 3) {
      navbar.classList.remove("-translate-y-full");
      navbar.classList.add("translate-y-0");
    } else if (currentScrollY < lastScrollY - 3) {
      navbar.classList.remove("translate-y-0");
      navbar.classList.add("-translate-y-full");
    }

    lastScrollY = currentScrollY;
  }

  // --------------------------------
  // ACTIVE SECTION LINK
  // --------------------------------
  function updateActiveLinks() {
    const sections = document.querySelectorAll("section[id]");
    let activeId = "home";

    sections.forEach((section) => {
      const rect = section.getBoundingClientRect();

      if (rect.top <= 160) {
        activeId = section.id;
      }
    });

    [...navLinks, ...mobileLinks].forEach((link) => {
      const href = link.getAttribute("href");

      if (!href || !href.startsWith("#")) return;

      const isActive = href === "#" + activeId;

      link.classList.toggle("text-[#41BA7E]", isActive);

      if (!isActive) {
        link.classList.remove("text-[#41BA7E]");
      }
    });
  }

  // --------------------------------
  // CLOSE MOBILE MENU
  // --------------------------------
  function closeMobileMenu() {
    menuOpen = false;

    mobileMenu.classList.add("hidden");

    menuIcon.classList.add("bx-menu");
    menuIcon.classList.remove("bx-x");

    menuToggle.setAttribute("aria-expanded", "false");

    pagesMenu.classList.add("hidden");

    pagesIcon.classList.remove("rotate-180");

    pagesToggle.setAttribute("aria-expanded", "false");

    updateNavbar();
  }

  // --------------------------------
  // MOBILE MENU TOGGLE
  // --------------------------------
  menuToggle.addEventListener("click", () => {
    menuOpen = !menuOpen;

    mobileMenu.classList.toggle("hidden", !menuOpen);

    menuIcon.classList.toggle("bx-menu", !menuOpen);
    menuIcon.classList.toggle("bx-x", menuOpen);

    menuToggle.setAttribute("aria-expanded", String(menuOpen));

    updateNavbar();
  });

  // --------------------------------
  // MOBILE PAGES DROPDOWN
  // --------------------------------
  pagesToggle.addEventListener("click", () => {
    const isOpen = !pagesMenu.classList.contains("hidden");

    pagesMenu.classList.toggle("hidden", isOpen);

    pagesIcon.classList.toggle("rotate-180", !isOpen);

    pagesToggle.setAttribute("aria-expanded", String(!isOpen));
  });

  // --------------------------------
  // MOBILE LINK CLICK
  // --------------------------------
  mobileLinks.forEach((link) => {
    link.addEventListener("click", () => {
      closeMobileMenu();
    });
  });

  // --------------------------------
  // CLOSE ON ESCAPE
  // --------------------------------
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && menuOpen) {
      closeMobileMenu();
      menuToggle.focus();
    }
  });

  // --------------------------------
  // CLOSE WHEN DESKTOP
  // --------------------------------
  window.addEventListener("resize", () => {
    if (window.innerWidth >= 1024 && menuOpen) {
      closeMobileMenu();
    }

    updateNavbar();
    updateActiveLinks();
  });

  // --------------------------------
  // SCROLL EVENTS
  // --------------------------------
  window.addEventListener(
    "scroll",
    () => {
      updateNavbar();
      updateActiveLinks();
    },
    { passive: true },
  );

  // Initial
  updateNavbar();
  updateActiveLinks();
});

// about 
document.addEventListener("DOMContentLoaded", () => {

    const elements = document.querySelectorAll(
        ".about-image-reveal, .about-content-reveal"
    );

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    if (reducedMotion) return;

    const observer = new IntersectionObserver((entries, obs) => {

        entries.forEach(entry => {

            if (!entry.isIntersecting) return;

            const element = entry.target;

            const animation = element.classList.contains(
                "about-image-reveal"
            ) ? "animate__fadeInLeft" : "animate__fadeInRight";

            element.classList.add(
                "animate__animated",
                animation
            );

            element.style.animationDuration = "1s";

            obs.unobserve(element);
        });

    }, {
        threshold: 0.1
    });

    elements.forEach(element => observer.observe(element));

});

// footer 

document.addEventListener("DOMContentLoaded", () => {

    //  COPYRIGHT YEAR 
    const footerYear = document.getElementById("footerYear");

    if (footerYear) {
        footerYear.textContent = new Date().getFullYear();
    }

    //  BACK TO TOP 
    const backToTop = document.getElementById("backToTop");

    if (!backToTop) return;

    function updateBackToTop() {

        const show = window.scrollY > 350;

        backToTop.classList.toggle("opacity-0", !show);
        backToTop.classList.toggle("pointer-events-none", !show);
        backToTop.classList.toggle("translate-y-5", !show);

        backToTop.classList.toggle("opacity-100", show);
        backToTop.classList.toggle("translate-y-0", show);

    }

    window.addEventListener("scroll", updateBackToTop, {
        passive: true
    });

    updateBackToTop();

    backToTop.addEventListener("click", () => {

        const reduceMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        window.scrollTo({
            top: 0,
            behavior: reduceMotion ? "instant" : "smooth"
        });

    });

});

