document.addEventListener("DOMContentLoaded", function () {
  const filter = document.getElementById("eventsFilter");
  if (!filter) return;

  const buttons = Array.from(filter.querySelectorAll(".pill"));
  const highlight = filter.querySelector(".events-filter__highlight");
  const cards = Array.from(
    document.querySelectorAll(".jazz-event-card[data-day]"),
  );

  if (!highlight || !buttons.length) return;

  function moveHighlight(button) {
    const inner = button.querySelector("span");
    if (!inner) return;

    const filterRect = filter.getBoundingClientRect();
    const innerRect = inner.getBoundingClientRect();
    const offsetLeft = innerRect.left - filterRect.left + filter.scrollLeft;

    highlight.style.left = `${offsetLeft}px`;
    highlight.style.width = `${innerRect.width}px`;
  }

  function keepPillVisible(button) {
    button.scrollIntoView({
      behavior: "smooth",
      block: "nearest",
      inline: "nearest",
    });
  }

  function applyFilter(day) {
    cards.forEach((card) => {
      const days = (card.dataset.day || "").split(" ").filter(Boolean);
      const show = day === "all" || days.includes(day);
      card.classList.toggle("is-hidden", !show);
    });
  }

  buttons.forEach((button) => {
    button.addEventListener("click", () => {
      buttons.forEach((btn) => btn.classList.remove("pill--active"));
      button.classList.add("pill--active");

      keepPillVisible(button);
      moveHighlight(button);
      applyFilter(button.dataset.filter);
    });
  });

  const activeButton = filter.querySelector(".pill--active") || buttons[0];

  activeButton.classList.add("pill--active");
  keepPillVisible(activeButton);
  moveHighlight(activeButton);
  applyFilter(activeButton.dataset.filter);

  window.addEventListener("resize", () => {
    const currentActive = filter.querySelector(".pill--active") || buttons[0];

    moveHighlight(currentActive);
  });

  filter.addEventListener("scroll", () => {
    const currentActive = filter.querySelector(".pill--active") || buttons[0];

    moveHighlight(currentActive);
  });
});
