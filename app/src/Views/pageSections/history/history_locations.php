<?php
/** @var \App\Models\PageSection $section */

$locations = $section->data['locations'] ?? [];
$payload = json_decode($section->content ?? '{}', true) ?: [];
$viewButtonLabel = trim((string) ($payload['viewButtonLabel'] ?? 'View Venue'));
$defaultLat = 52.3814;
$defaultLng = 4.6368;
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<section class="history-locations" id="locations">
    <div class="history-locations__layout">
        <div class="history-locations__cards">
            <?php foreach ($locations as $location): ?>
            <?php
            $imageUrl = trim((string) ($location['imageUrl'] ?? ''));
            $title = htmlspecialchars((string) ($location['title'] ?? ''));
            $subtitle = htmlspecialchars((string) ($location['subtitle'] ?? ''));
            $address = htmlspecialchars((string) ($location['address'] ?? ''));
            $slug = htmlspecialchars((string) ($location['slug'] ?? ''));
            $lat = (float) ($location['lat'] ?? 0);
            $lng = (float) ($location['lng'] ?? 0);
            $zoom = (int) ($location['zoom'] ?? 17);
            $hasMap = (bool) ($location['hasMap'] ?? false);
            ?>
            <article class="history-location-card">
                <?php if ($imageUrl !== ''): ?>
                <img class="history-location-card__image" src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= $title ?>" loading="lazy">
                <?php endif; ?>

                <div class="history-location-card__body">
                    <h3 class="history-location-card__title"><?= $title ?></h3>
                    <p class="history-location-card__subtitle"><?= $subtitle ?></p>

                    <?php if ($address !== ''): ?>
                    <div class="history-location-card__address">
                        <span class="history-location-card__address-icon">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/></svg>
                        </span>
                        <span><?= $address ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="history-location-card__buttons">
                        <?php if ($hasMap): ?>
                        <button class="history-location-card__map-btn" type="button" aria-label="Show <?= $title ?> on map" onclick="historyMapFocus(<?= $lat ?>, <?= $lng ?>, <?= $zoom ?>, '<?= addslashes((string) ($location['title'] ?? '')) ?>')">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M20.5 3l-.16.03L15 5.1 9 3 3.36 4.9c-.21.07-.36.25-.36.48V20.5c0 .28.22.5.5.5l.16-.03L9 18.9l6 2.1 5.64-1.9c.21-.07.36-.25.36-.48V3.5c0-.28-.22-.5-.5-.5zM15 19l-6-2.11V5l6 2.11V19z"/></svg>
                        </button>
                        <?php endif; ?>

                        <a class="history-location-card__view-btn" href="/history/<?= $slug ?>"><?= htmlspecialchars($viewButtonLabel) ?></a>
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
    const firstLocation = <?= json_encode($locations[0] ?? null) ?>;
    const initialLat = firstLocation && firstLocation.hasMap ? Number(firstLocation.lat) : <?= $defaultLat ?>;
    const initialLng = firstLocation && firstLocation.hasMap ? Number(firstLocation.lng) : <?= $defaultLng ?>;
    const initialZoom = firstLocation && firstLocation.hasMap ? Number(firstLocation.zoom) : 15;
    const initialTitle = firstLocation && firstLocation.title ? firstLocation.title : 'History venue';
    const map = L.map('historyMap', { scrollWheelZoom: true, zoomControl: true }).setView([initialLat, initialLng], initialZoom);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a>',
        maxZoom: 19,
    }).addTo(map);

    let currentMarker = L.marker([initialLat, initialLng]).addTo(map).bindPopup(initialTitle).openPopup();

    window.historyMapFocus = function(lat, lng, zoom, title) {
        if (currentMarker) {
            map.removeLayer(currentMarker);
        }

        currentMarker = L.marker([lat, lng]).addTo(map).bindPopup(title).openPopup();
        map.flyTo([lat, lng], zoom || 17, { duration: 0.8 });
    };
})();
</script>
