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
