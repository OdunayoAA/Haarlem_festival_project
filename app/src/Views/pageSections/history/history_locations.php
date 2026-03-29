<?php
/** @var \App\Models\PageSection $section */

use App\ViewModels\History\HistoryLocationsViewModel;

$vm = HistoryLocationsViewModel::fromSection($section);
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<section class="history-locations" id="locations">
    <div class="history-locations__layout">
        <div class="history-locations__cards">
            <?php foreach ($vm->locations as $loc): ?>
                <article class="history-location-card">
                    <img class="history-location-card__image"
                         src="<?= htmlspecialchars($loc->image, ENT_QUOTES, 'UTF-8') ?>"
                         alt="<?= htmlspecialchars($loc->title, ENT_QUOTES, 'UTF-8') ?>"
                         loading="lazy">

                    <div class="history-location-card__body">
                        <h3 class="history-location-card__title"><?= htmlspecialchars($loc->title, ENT_QUOTES, 'UTF-8') ?></h3>
                        <p class="history-location-card__subtitle"><?= htmlspecialchars($loc->subtitle, ENT_QUOTES, 'UTF-8') ?></p>

                        <div class="history-location-card__address">
                            <span class="history-location-card__address-icon">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/>
                                </svg>
                            </span>
                            <span><?= htmlspecialchars($loc->address, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>

                        <div class="history-location-card__buttons">
                            <button class="history-location-card__map-btn"
                                    type="button"
                                    aria-label="Show <?= htmlspecialchars($loc->title, ENT_QUOTES, 'UTF-8') ?> on map"
                                    onclick="historyMapFocus(<?= $loc->lat ?>, <?= $loc->lng ?>, '<?= addslashes($loc->title) ?>')">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20.5 3l-.16.03L15 5.1 9 3 3.36 4.9c-.21.07-.36.25-.36.48V20.5c0 .28.22.5.5.5l.16-.03L9 18.9l6 2.1 5.64-1.9c.21-.07.36-.25.36-.48V3.5c0-.28-.22-.5-.5-.5zM15 19l-6-2.11V5l6 2.11V19z"/>
                                </svg>
                            </button>

                            <a class="history-location-card__view-btn" href="<?= htmlspecialchars($loc->viewUrl, ENT_QUOTES, 'UTF-8') ?>">
                                View Venue
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="history-locations__map-wrap">
            <div id="historyMap"></div>
        </div>
    </div>
</section>

<script>
(function() {
    const map = L.map('historyMap', {
        scrollWheelZoom: true,
        zoomControl: true,
    }).setView([<?= $vm->defaultLat ?>, <?= $vm->defaultLng ?>], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a>',
        maxZoom: 19,
    }).addTo(map);

    let currentMarker = null;

    currentMarker = L.marker([<?= $vm->defaultLat ?>, <?= $vm->defaultLng ?>])
        .addTo(map)
        .bindPopup('<?= addslashes($vm->locations[0]->title ?? 'Church of St. Bavo') ?>')
        .openPopup();

    window.historyMapFocus = function(lat, lng, title) {
        if (currentMarker) {
            map.removeLayer(currentMarker);
        }
        currentMarker = L.marker([lat, lng])
            .addTo(map)
            .bindPopup(title)
            .openPopup();
        map.flyTo([lat, lng], 17, { duration: 0.8 });
    };
})();
</script>

<script>
(function() {
    const mapWrap = document.querySelector('.history-locations__map-wrap');
    const section = document.querySelector('.history-locations__layout');
    if (!mapWrap || !section) return;

    const offset = 100;
    let originalRect = null;

    function captureOriginal() {
        mapWrap.style.position = '';
        mapWrap.style.top = '';
        mapWrap.style.left = '';
        mapWrap.style.width = '';
        originalRect = mapWrap.getBoundingClientRect();
    }

    function positionMap() {
        if (!originalRect) captureOriginal();

        const sectionRect = section.getBoundingClientRect();
        const sectionTop = sectionRect.top + window.scrollY;
        const sectionBottom = sectionTop + section.offsetHeight - mapWrap.offsetHeight;
        const scrollY = window.scrollY + offset;

        if (scrollY < sectionTop) {
            mapWrap.style.position = '';
            mapWrap.style.top = '';
            mapWrap.style.left = '';
            mapWrap.style.width = '';
        } else if (scrollY > sectionBottom) {
            mapWrap.style.position = 'absolute';
            mapWrap.style.top = (section.offsetHeight - mapWrap.offsetHeight) + 'px';
            mapWrap.style.left = (originalRect.left - section.getBoundingClientRect().left - window.scrollX) + 'px';
            mapWrap.style.width = originalRect.width + 'px';
        } else {
            mapWrap.style.position = 'fixed';
            mapWrap.style.top = offset + 'px';
            mapWrap.style.left = originalRect.left + 'px';
            mapWrap.style.width = originalRect.width + 'px';
        }
    }

    window.addEventListener('resize', function() {
        originalRect = null;
        positionMap();
    });

    window.addEventListener('scroll', positionMap);
    positionMap();
})();
</script>

