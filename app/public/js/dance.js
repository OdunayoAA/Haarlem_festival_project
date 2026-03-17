document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.dance-program__tab');
    const cards = document.querySelectorAll('.dance-event-card');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('is-active'));
            tab.classList.add('is-active');

            const day = tab.dataset.day;

            cards.forEach(card => {
                if (day === 'all' || card.dataset.day === day) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});