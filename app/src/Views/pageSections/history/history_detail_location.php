<?php
/** @var \App\ViewModels\Page\PublicPageSectionViewModel $section */

use App\ViewModels\History\HistoryDetailLocationViewModel;

$vm = HistoryDetailLocationViewModel::fromSection($section);
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<section class="history-detail-section">
    <div class="history-detail-section__inner">

        <div class="history-detail-section__text">
            <h2 class="history-detail-section__title"><?= htmlspecialchars($vm->title, ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="history-detail-section__body history-detail-section__body--bordered">
                <?php foreach ($vm->bodyLines as $paragraph): ?>
                    <p><?= htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="history-detail-section__media">
            <div class="history-detail-section__map-wrap">
                <div id="historyDetailMap" class="history-detail-section__map"
                     data-lat="<?= htmlspecialchars((string) $vm->lat, ENT_QUOTES, 'UTF-8') ?>"
                     data-lng="<?= htmlspecialchars((string) $vm->lng, ENT_QUOTES, 'UTF-8') ?>"
                     data-zoom="<?= (int) $vm->zoom ?>"
                     data-title="<?= htmlspecialchars($vm->title, ENT_QUOTES, 'UTF-8') ?>"></div>
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    var mapElement = document.getElementById('historyDetailMap');
    if (!mapElement) {
        return;
    }

    var lat = parseFloat(mapElement.getAttribute('data-lat'));
    var lng = parseFloat(mapElement.getAttribute('data-lng'));
    var zoom = parseInt(mapElement.getAttribute('data-zoom'), 10);
    var title = mapElement.getAttribute('data-title') || '';

    if (isNaN(lat) || isNaN(lng)) {
        return;
    }

    var mapWrap = mapElement.closest('.history-detail-section__map-wrap');

    // Forces the map container to carry real pixel dimensions even when flex //
    // column flow gives it an indeterminate box. Leaflet refuses to render //
    // tiles in a zero-size container, so we guarantee a minimum here. //
    var ensureContainerSize = function() {
        var rect = mapElement.getBoundingClientRect();
        if (rect.width < 50 || rect.height < 50) {
            mapElement.style.height = '360px';
            mapElement.style.minHeight = '360px';
            if (mapWrap !== null) {
                mapWrap.style.height = '360px';
                mapWrap.style.minHeight = '360px';
                mapWrap.style.width = '100%';
            }
        }
    };

    ensureContainerSize();

    var map = L.map('historyDetailMap').setView([lat, lng], zoom || 17);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a>',
        maxZoom: 19,
    }).addTo(map);

    L.marker([lat, lng]).addTo(map).bindPopup(title).openPopup();

    // Leaflet caches dimensions at init time. When the layout flips between //
    // desktop and mobile, the container resizes but Leaflet never recalculates //
    // on its own. Force a recalculation on viewport resize and again right //
    // after the tile layer settles so the map never renders blank. //
    var scheduleInvalidation = function() {
        window.setTimeout(function() {
            ensureContainerSize();
            map.invalidateSize();
        }, 0);
    };

    scheduleInvalidation();
    window.addEventListener('resize', scheduleInvalidation);
    window.addEventListener('orientationchange', scheduleInvalidation);

    if ('ResizeObserver' in window) {
        var observer = new ResizeObserver(scheduleInvalidation);
        observer.observe(mapElement);
        if (mapWrap !== null) {
            observer.observe(mapWrap);
        }
    }
})();
</script>
