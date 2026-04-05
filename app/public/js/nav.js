const nav = document.querySelector(".nav");
const navToggle = nav?.querySelector(".nav-toggle");
const dropdowns = nav ? nav.querySelectorAll(".dropdown") : [];

function closeNav() {
  if (!nav) return;

  nav.classList.remove("is-open");

  if (navToggle) {
    navToggle.setAttribute("aria-expanded", "false");
  }

  dropdowns.forEach((drop) => drop.classList.remove("is-open"));
}

dropdowns.forEach((drop) => {
  const btn = drop.querySelector(".dropdown__btn");

  if (!btn) {
    return;
  }

  btn.addEventListener("click", (e) => {
    e.stopPropagation();

    dropdowns.forEach((d) => {
      if (d !== drop) d.classList.remove("is-open");
    });

    drop.classList.toggle("is-open");
  });
});

if (navToggle) {
  navToggle.addEventListener("click", (e) => {
    e.stopPropagation();

    const isOpen = nav.classList.toggle("is-open");
    navToggle.setAttribute("aria-expanded", String(isOpen));

    if (!isOpen) {
      dropdowns.forEach((drop) => drop.classList.remove("is-open"));
    }
  });
}

nav?.querySelector(".menu")?.addEventListener("click", (e) => {
  if (e.target.closest("a, button[type='submit']")) {
    closeNav();
  }
});

document.addEventListener("click", (e) => {
  if (nav && !nav.contains(e.target)) {
    closeNav();
  }
});

document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") {
    closeNav();
  }
});

window.addEventListener("resize", () => {
  if (window.innerWidth > 991) {
    closeNav();
  }
});
