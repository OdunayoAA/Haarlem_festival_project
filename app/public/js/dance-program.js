document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.dance-program__tab');
    const cards = document.querySelectorAll('.dance-event-card');
    const popup = document.getElementById('danceDjPopup');
    const popupGrid = document.getElementById('danceDjPopupGrid');
    const popupClose = document.getElementById('danceDjPopupClose');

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

    if (!popup || !popupGrid || !popupClose) return;

    function closePopup() {
        popup.hidden = true;
        popupGrid.innerHTML = '';
    }

    function openPopup(artists) {
        popupGrid.innerHTML = '';

        artists.forEach(artist => {
            const card = document.createElement('a');
            card.href = `/dance/artist/${artist.slug}`;
            card.className = 'dance-dj-popup__card';

            card.innerHTML = `
                <img src="${artist.image_url}" alt="${artist.name}" class="dance-dj-popup__image">
                <h3 class="dance-dj-popup__name">${artist.name}</h3>
            `;

            popupGrid.appendChild(card);
        });

        popup.hidden = false;
    }

    document.querySelectorAll('.js-open-dj-popup').forEach(button => {
        button.addEventListener('click', () => {
            const raw = button.dataset.artists;
            if (!raw) return;

            try {
                openPopup(JSON.parse(raw));
            } catch (error) {
                console.error('Popup parse error:', error);
            }
        });
    });

    popupClose.addEventListener('click', closePopup);
    popup.querySelector('.dance-dj-popup__backdrop')?.addEventListener('click', closePopup);

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !popup.hidden) {
            closePopup();
        }
    });
});