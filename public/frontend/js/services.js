document.querySelectorAll(".service-flip").forEach((card) => {
  const inner = card.querySelector(".service-flip-inner");

  if (!inner) return;

  let flipped = false;

  function setFlip(value) {
    flipped = value;

    inner.style.transform = flipped ? "rotateY(180deg)" : "rotateY(0deg)";

    card.setAttribute("aria-pressed", String(flipped));
  }

  // Desktop hover
  card.addEventListener("mouseenter", () => {
    if (window.matchMedia("(hover: hover)").matches) {
      setFlip(true);
    }
  });

  card.addEventListener("mouseleave", () => {
    if (window.matchMedia("(hover: hover)").matches) {
      setFlip(false);
    }
  });

  // Mobile touch / click
  card.addEventListener("click", (event) => {
    if (event.target.closest("a")) return;

    if (!window.matchMedia("(hover: hover)").matches) {
      setFlip(!flipped);
    }
  });

  // Keyboard accessibility
  card.addEventListener("keydown", (event) => {
    if (event.target !== card || (event.key !== "Enter" && event.key !== " "))
      return;

    event.preventDefault();
    setFlip(!flipped);
  });
});
