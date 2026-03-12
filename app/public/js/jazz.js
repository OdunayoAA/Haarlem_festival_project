document.addEventListener("click", async (e) => {
  const openBtn = e.target.closest(".js-open-ticket-modal");
  if (openBtn) {
    const sessionId = openBtn.dataset.sessionId;
    const root = document.getElementById("ticket-modal-root");
    if (!root) return;

    const res = await fetch(`/jazz/session/${sessionId}/tickets`, {
      headers: { "X-Requested-With": "fetch" },
    });

    if (!res.ok) {
      alert("Could not load ticket modal");
      return;
    }

    root.innerHTML = await res.text();
    return;
  }

  if (e.target.closest(".js-close-ticket-modal")) {
    const root = document.getElementById("ticket-modal-root");
    if (root) root.innerHTML = "";
  }
});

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

    highlight.style.left = `${innerRect.left - filterRect.left}px`;
    highlight.style.width = `${innerRect.width}px`;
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

      moveHighlight(button);
      applyFilter(button.dataset.filter);
    });
  });

  const activeButton = filter.querySelector(".pill--active") || buttons[0];

  activeButton.classList.add("pill--active");
  moveHighlight(activeButton);
  applyFilter(activeButton.dataset.filter);

  window.addEventListener("resize", () => {
    const currentActive = filter.querySelector(".pill--active") || buttons[0];

    moveHighlight(currentActive);
  });
});
