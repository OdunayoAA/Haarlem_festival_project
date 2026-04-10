<?php
/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

use App\ViewModels\History\HistoryLocationsViewModel;

$vm = HistoryLocationsViewModel::fromSection($section);
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<section class="history-locations" id="locations">
    <div class="history-locations__layout">
        <div class="history-locations__cards">
            <?php foreach ($vm->locations as $location): ?>
                <?php $imageUrl = $vm->locationImageUrl($location); ?>
                <article class="history-location-card">
                    <?php if ($imageUrl !== ''): ?>
                        <img class="history-location-card__image"
                             src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>"
                             alt="<?= htmlspecialchars($location->title, ENT_QUOTES, 'UTF-8') ?>"
                             loading="lazy">
                    <?php endif; ?>

                    <div class="history-location-card__body">
                        <h3 class="history-location-card__title"><?= htmlspecialchars($location->title, ENT_QUOTES, 'UTF-8') ?></h3>
                        <?php if ($location->subtitle !== ''): ?>
                            <p class="history-location-card__subtitle"><?= htmlspecialchars($location->subtitle, ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>

                        <?php if ($location->displayAddress !== ''): ?>
                            <div class="history-location-card__address">
                                <span class="history-location-card__address-icon">
                                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/>
                                    </svg>
                                </span>
                                <span><?= htmlspecialchars($location->displayAddress, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="history-location-card__buttons">
                            <?php if ($location->hasMap): ?>
                                <button class="history-location-card__map-btn"
                                        type="button"
                                        aria-label="Show <?= htmlspecialchars($location->title, ENT_QUOTES, 'UTF-8') ?> on map"
                                        data-lat="<?= htmlspecialchars((string) $location->lat, ENT_QUOTES, 'UTF-8') ?>"
                                        data-lng="<?= htmlspecialchars((string) $location->lng, ENT_QUOTES, 'UTF-8') ?>"
                                        data-zoom="<?= (int) $location->zoom ?>"
                                        data-title="<?= htmlspecialchars($location->title, ENT_QUOTES, 'UTF-8') ?>">
                                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M20.5 3l-.16.03L15 5.1 9 3 3.36 4.9c-.21.07-.36.25-.36.48V20.5c0 .28.22.5.5.5l.16-.03L9 18.9l6 2.1 5.64-1.9c.21-.07.36-.25.36-.48V3.5c0-.28-.22-.5-.5-.5zM15 19l-6-2.11V5l6 2.11V19z"/>
                                    </svg>
                                </button>
                            <?php endif; ?>

                            <?php if ($location->viewUrl !== ''): ?>
                                <a class="history-location-card__view-btn" href="<?= htmlspecialchars($location->viewUrl, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($vm->viewButtonLabel, ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            <?php endif; ?>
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
    var initialLat = <?= json_encode($vm->defaultLat) ?>;
    var initialLng = <?= json_encode($vm->defaultLng) ?>;
    var initialZoom = <?= (int) $vm->defaultZoom ?>;
    var hasAnyMapped = <?= $vm->hasAnyMappedVenue() ? 'true' : 'false' ?>;
    var initialTitle = <?= json_encode($vm->locations[0]->title ?? 'History venue') ?>;

    var map = L.map('historyMap', { scrollWheelZoom: true, zoomControl: true })
        .setView([initialLat, initialLng], initialZoom);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a>',
        maxZoom: 19,
    }).addTo(map);

    var currentMarker = null;
    if (hasAnyMapped) {
        currentMarker = L.marker([initialLat, initialLng]).addTo(map).bindPopup(initialTitle).openPopup();
    }

    // Leaflet caches dimensions at init time. When the layout flips between //
    // desktop and mobile the container resizes but Leaflet never recalculates //
    // on its own, so tiles render blank. Force a recalculation whenever the //
    // viewport or the map container changes size. //
    var scheduleInvalidation = function() {
        window.setTimeout(function() { map.invalidateSize(); }, 0);
    };

    scheduleInvalidation();
    window.addEventListener('resize', scheduleInvalidation);
    window.addEventListener('orientationchange', scheduleInvalidation);

    if ('ResizeObserver' in window) {
        var mapContainer = document.getElementById('historyMap');
        if (mapContainer) {
            var observer = new ResizeObserver(scheduleInvalidation);
            observer.observe(mapContainer);
        }
    }

    function focusOnVenue(lat, lng, zoom, title) {
        if (currentMarker) {
            map.removeLayer(currentMarker);
        }

        currentMarker = L.marker([lat, lng]).addTo(map).bindPopup(title).openPopup();
        map.flyTo([lat, lng], zoom || 17, { duration: 0.8 });
    }

    document.querySelectorAll('.history-location-card__map-btn').forEach(function(button) {
        button.addEventListener('click', function() {
            var lat = parseFloat(this.getAttribute('data-lat'));
            var lng = parseFloat(this.getAttribute('data-lng'));
            var zoom = parseInt(this.getAttribute('data-zoom'), 10);
            var title = this.getAttribute('data-title') || '';

            if (isNaN(lat) || isNaN(lng)) {
                return;
            }

            focusOnVenue(lat, lng, zoom, title);
        });
    });
})();
</script>
