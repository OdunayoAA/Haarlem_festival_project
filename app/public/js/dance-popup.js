document.addEventListener('DOMContentLoaded', () => {
    const popup = document.getElementById('danceDjPopup');
    const popupGrid = document.getElementById('danceDjPopupGrid');
    const popupClose = document.getElementById('danceDjPopupClose');
    const openButtons = document.querySelectorAll('.js-open-dj-popup');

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

    openButtons.forEach(button => {
        button.addEventListener('click', () => {
            const raw = button.dataset.artists;

            if (!raw) return;

            try {
                const artists = JSON.parse(raw);
                openPopup(artists);
            } catch (error) {
                console.error('Popup artist data parse error:', error);
            }
        });
    });

    popupClose.addEventListener('click', closePopup);
    popup.querySelector('.dance-dj-popup__backdrop')?.addEventListener('click', closePopup);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !popup.hidden) {
            closePopup();
        }
    });
});