<?php

/** @var \App\Models\Database\Content\PageSection $section */

use App\ViewModels\Home\HomeLocationsViewModel;

$locationRepo  = new \App\Repositories\Location\LocationRepository();
$eventTypeRepo = new \App\Repositories\EventType\EventTypeRepository();

$vm = HomeLocationsViewModel::fromData(
    $locationRepo->findAllWithEventTypes(),
    $eventTypeRepo->findAll(),
    $section
);
$locationsWithTags = $vm->locationsWithTags;
$eventTypeConfig   = $vm->eventTypeConfig;
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<section class="py-4 pb-5" id="home-locations">
    <article class="hf-locations">
        <div class="row g-4 align-items-start">

            <!-- Left: title + filter cards -->
            <div class="col-lg-5">
                <div class="pad">
                    <!-- Maroon left border spans ONLY title + filter heading -->
                    <div class="hf-locations-header">
                        <?php if (($section->title ?? '') !== ''): ?>
                            <h2 class="hf-locations-title"><?= htmlspecialchars((string) $section->title, ENT_QUOTES, 'UTF-8') ?></h2>
                        <?php endif; ?>
                        <p class="hf-filter-head">Filter by Event Type</p>
                    </div>

                    <p class="hf-filter-help">Select the types of events you're interested in</p>

                    <div class="hf-filter-card-grid">
                        <button type="button" class="hf-filter-show-all is-active" data-filter="all">
                            <span class="hf-filter-show-all__dot"></span>
                            Show All Events
                        </button>

                        <?php foreach ($eventTypeConfig as $slug => $cfg): ?>
                            <label class="hf-filter-card" data-filter="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="checkbox" class="hf-filter-card__checkbox" value="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>">
                                <span class="hf-filter-card__check"></span>
                                <span class="hf-filter-card__icon" style="color:<?= htmlspecialchars($cfg['color'], ENT_QUOTES, 'UTF-8') ?>">
                                    <svg viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                        <path d="<?= htmlspecialchars($cfg['icon'], ENT_QUOTES, 'UTF-8') ?>"/>
                                    </svg>
                                </span>
                                <span class="hf-filter-card__label"><?= htmlspecialchars($cfg['label'], ENT_QUOTES, 'UTF-8') ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Right: Leaflet map -->
            <div class="col-lg-7">
                <div class="hf-home-map-wrap">
                    <div id="homeLocationsMap"></div>
                </div>
            </div>

        </div>
    </article>
</section>

<script>
(function () {
    const map = L.map('homeLocationsMap', {
        scrollWheelZoom: false,
        zoomControl: true,
    }).setView([52.3814, 4.6368], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19,
    }).addTo(map);

    // --- PHP data ---
    const locations = <?= json_encode(
        array_values(array_filter(array_map(static function (array $item): ?array {
            $loc  = $item['location'];
            if ($loc->lat === null || $loc->lng === null) return null;
            $tags = $item['tags'];
            return [
                'name'    => $loc->name,
                'address' => trim(($loc->address ?? '') . (($loc->city ?? '') !== '' ? ', ' . $loc->city : '')),
                'lat'     => $loc->lat,
                'lng'     => $loc->lng,
                'tags'    => array_map(static fn(string $t): string => strtolower($t), $tags),
            ];
        }, $locationsWithTags))),
        JSON_UNESCAPED_UNICODE
    ) ?>;

    const colorMap = <?= json_encode(array_combine(
        array_keys($eventTypeConfig),
        array_map(static fn(array $c): string => $c['color'], $eventTypeConfig)
    ), JSON_UNESCAPED_UNICODE) ?>;

    const iconMap = <?= json_encode(array_combine(
        array_keys($eventTypeConfig),
        array_map(static fn(array $c): string => $c['icon'], $eventTypeConfig)
    ), JSON_UNESCAPED_UNICODE) ?>;

    // --- Icon factories ---

    // Summary pin: event-type icon + count badge (shown when nothing is selected)
    function makeSummaryIcon(color, svgPath, count) {
        return L.divIcon({
            html: `<svg width="44" height="54" viewBox="0 0 44 54" xmlns="http://www.w3.org/2000/svg">
                     <path d="M22 0C9.85 0 0 9.85 0 22c0 16.5 22 32 22 32s22-15.5 22-32C44 9.85 34.15 0 22 0z" fill="${color}"/>
                     <circle cx="22" cy="21" r="15" fill="white"/>
                     <g transform="translate(11,10) scale(0.875)" fill="${color}"><path d="${svgPath}"/></g>
                     <circle cx="35" cy="11" r="9" fill="${color}" stroke="white" stroke-width="2.5"/>
                     <text x="35" y="15" text-anchor="middle" dominant-baseline="middle"
                           fill="white" font-size="9" font-weight="900"
                           font-family="Arial,Helvetica,sans-serif">${count}</text>
                   </svg>`,
            iconSize:    [44, 54],
            iconAnchor:  [22, 54],
            popupAnchor: [0, -54],
            className:   'hf-map-marker',
        });
    }

    // Detail pin: event-type icon only (shown when a filter is selected)
    function makeDetailIcon(color, svgPath) {
        return L.divIcon({
            html: `<svg width="32" height="42" viewBox="0 0 32 42" xmlns="http://www.w3.org/2000/svg">
                     <path d="M16 0C7.16 0 0 7.16 0 16c0 12 16 26 16 26s16-14 16-26C32 7.16 24.84 0 16 0z" fill="${color}"/>
                     <circle cx="16" cy="16" r="10" fill="white"/>
                     <g transform="translate(8,8) scale(0.667)" fill="${color}"><path d="${svgPath}"/></g>
                   </svg>`,
            iconSize:    [32, 42],
            iconAnchor:  [16, 42],
            popupAnchor: [0, -42],
            className:   'hf-map-marker',
        });
    }

    // --- Group locations by event type ---
    const typeGroups = {};
    locations.forEach(loc => {
        loc.tags.forEach(tag => {
            if (!typeGroups[tag]) typeGroups[tag] = [];
            typeGroups[tag].push(loc);
        });
    });

    // --- Build summary markers (one per event type, centroid position) ---
    const summaryMarkers = [];
    Object.entries(typeGroups).forEach(([tag, locs]) => {
        const color   = colorMap[tag] || '#6F1D1B';
        const path    = iconMap[tag]  || '';
        const count   = locs.length;
        const avgLat  = locs.reduce((s, l) => s + l.lat, 0) / count;
        const avgLng  = locs.reduce((s, l) => s + l.lng, 0) / count;
        const label   = tag.charAt(0).toUpperCase() + tag.slice(1);
        const names   = locs.map(l => l.name).join('<br>');

        const marker = L.marker([avgLat, avgLng], { icon: makeSummaryIcon(color, path, count) })
            .bindPopup(`<strong>${label}</strong><br>${count} location${count !== 1 ? 's' : ''}<br><small>${names}</small>`);
        marker._tag = tag;
        summaryMarkers.push(marker);
    });

    // --- Build detail markers (one per location, NOT added to map yet) ---
    const detailMarkers = locations.map(loc => {
        const primaryTag = loc.tags[0] || '';
        const color      = colorMap[primaryTag] || '#6F1D1B';
        const path       = iconMap[primaryTag]  || '';

        const marker = L.marker([loc.lat, loc.lng], { icon: makeDetailIcon(color, path) })
            .bindPopup(`<strong>${loc.name}</strong><br><small>${loc.address}</small>`);
        marker._locData = loc;
        return marker;
    });

    // --- View helpers ---
    function showSummaryView() {
        detailMarkers.forEach(m => { if (map.hasLayer(m)) map.removeLayer(m); });
        summaryMarkers.forEach(m => { if (!map.hasLayer(m)) m.addTo(map); });
    }

    function showDetailView(activeTags) {
        summaryMarkers.forEach(m => { if (map.hasLayer(m)) map.removeLayer(m); });
        detailMarkers.forEach(m => {
            const show = m._locData.tags.some(t => activeTags.includes(t));
            if ( show && !map.hasLayer(m)) m.addTo(map);
            if (!show &&  map.hasLayer(m)) map.removeLayer(m);
        });
    }

    // --- Main update ---
    const section    = document.getElementById('home-locations');
    const showAllBtn = section.querySelector('.hf-filter-show-all');
    const checkboxes = section.querySelectorAll('.hf-filter-card__checkbox');

    function updateMap() {
        const active = [...checkboxes].filter(cb => cb.checked).map(cb => cb.value);

        if (active.length === 0) {
            showAllBtn.classList.remove('is-active');
            showSummaryView();
        } else {
            showAllBtn.classList.toggle('is-active', active.length === checkboxes.length);
            showDetailView(active);
        }
    }

    checkboxes.forEach(cb => cb.addEventListener('change', updateMap));

    // Show All always checks everything
    showAllBtn.addEventListener('click', () => {
        checkboxes.forEach(cb => { cb.checked = true; });
        updateMap();
    });

    // Default: nothing checked â†’ summary view
    updateMap();
})();
</script>
