const dropdowns = document.querySelectorAll(".dropdown");

dropdowns.forEach((drop) => {
  const btn = drop.querySelector(".dropdown__btn");

  btn.addEventListener("click", (e) => {
    e.stopPropagation();

    // close other dropdowns
    dropdowns.forEach((d) => {
      if (d !== drop) d.classList.remove("is-open");
    });

    // toggle current
    drop.classList.toggle("is-open");
  });
});

// click outside closes all
document.addEventListener("click", () => {
  dropdowns.forEach((d) => d.classList.remove("is-open"));
});
