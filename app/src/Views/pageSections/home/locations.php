<?php

/** @var \App\Models\PageSection $section */

require_once __DIR__ . '/_helpers.php';

// Load locations with their event type tags directly from the repository
$locationRepo = new \App\Repositories\Location\LocationRepository();
$locationsWithTags = $locationRepo->findAllWithEventTypes();

// Load event types from database (CMS-ready)
$eventTypeRepo = new \App\Repositories\EventType\EventTypeRepository();
$eventTypes = $eventTypeRepo->findAll();

$labelOverrides = ['Stories' => 'Story Telling'];

$eventTypeConfig = [];
foreach ($eventTypes as $et) {
    $eventTypeConfig[$et->name] = [
        'label' => $labelOverrides[$et->name] ?? $et->name,
        'color' => $et->color ?? '#999',
        'icon'  => $et->icon ?? '',
        'slug'  => $et->slug ?? strtolower($et->name),
    ];
}

// Build locations JSON for JavaScript
$mapLocations = [];
foreach ($locationsWithTags as $item) {
    $loc = $item['location'];
    if (!$loc->hasCoordinates()) continue;

    $tags = $item['tags'];
    $primaryTag = $tags[0] ?? 'Yummy';
    $config = $eventTypeConfig[$primaryTag] ?? $eventTypeConfig['Yummy'];

    $mapLocations[] = [
        'id'      => $loc->id,
        'name'    => $loc->name,
        'address' => $loc->fullAddress(),
        'lat'     => $loc->lat,
        'lng'     => $loc->lng,
        'tags'    => array_map(fn($t) => strtolower($t), $tags),
        'color'   => $config['color'],
    ];
}

$payload = homeSectionPayload($section);
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<section class="py-4 pb-5" id="home-locations">
    <article class="hf-locations">
        <div class="row g-4 align-items-start">
            <!-- Left side: title + filters -->
            <div class="col-lg-5">
                <div class="pad">
                    <div class="hf-locations-header">
                        <h2 class="hf-locations-title">Check locations</h2>
                        <p class="hf-filter-head">Filter by Event Type</p>
                    </div>

                    <p class="hf-filter-help">Select the types of events you're interested in</p>

                    <div class="hf-filter-card-grid">
                        <button type="button" class="hf-filter-show-all is-active" data-filter="all">
                            <span class="hf-filter-show-all__dot"></span>
                            Show all Events
                        </button>

                        <?php foreach ($eventTypeConfig as $key => $config): ?>
                            <label class="hf-filter-card" data-filter="<?= $config['slug'] ?>">
                                <input type="checkbox" class="hf-filter-card__checkbox" value="<?= $config['slug'] ?>" checked>
                                <span class="hf-filter-card__check"></span>
                                <span class="hf-filter-card__icon" style="color: <?= $config['color'] ?>;">
                                    <svg viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><?= $config['icon'] ?></svg>
                                </span>
                                <span class="hf-filter-card__label"><?= htmlspecialchars($config['label'], ENT_QUOTES, 'UTF-8') ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Right side: Leaflet map -->
            <div class="col-lg-7">
                <div class="hf-home-map-wrap">
                    <div id="homeLocationsMap"></div>
                </div>
            </div>
        </div>
    </article>
</section>

<script>
    (function() {
        const locations = <?= json_encode($mapLocations, JSON_UNESCAPED_UNICODE) ?>;
        const eventColors = <?= json_encode(array_combine(
                                array_map(fn($c) => $c['slug'], $eventTypeConfig),
                                array_map(fn($c) => $c['color'], $eventTypeConfig)
                            ), JSON_UNESCAPED_UNICODE) ?>;

        const eventIcons = <?= json_encode(array_combine(
                                array_map(fn($c) => $c['slug'], $eventTypeConfig),
                                array_map(fn($c) => $c['icon'], $eventTypeConfig)
                            ), JSON_UNESCAPED_UNICODE) ?>;

        const map = L.map('homeLocationsMap', {
            scrollWheelZoom: true,
            zoomControl: true,
        }).setView([52.3814, 4.6368], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a>',
            maxZoom: 19,
        }).addTo(map);

        function createMarkerIcon(color, svgPath, count) {
            const hasCount = count !== '' && count !== undefined;
            const svg = hasCount ?
                `<svg width="36" height="46" viewBox="0 0 36 46" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 0C8.06 0 0 8.06 0 18c0 13.5 18 28 18 28s18-14.5 18-28C36 8.06 27.94 0 18 0z" fill="${color}"/>
            <circle cx="18" cy="17" r="11" fill="white"/>
            <text x="18" y="21" text-anchor="middle" fill="${color}" font-size="13" font-weight="800" font-family="Arial,sans-serif">${count}</text>
          </svg>` :
                `<svg width="32" height="42" viewBox="0 0 32 42" xmlns="http://www.w3.org/2000/svg">
            <path d="M16 0C7.16 0 0 7.16 0 16c0 12 16 26 16 26s16-14 16-26C32 7.16 24.84 0 16 0z" fill="${color}"/>
            <circle cx="16" cy="16" r="10" fill="white"/>
            <g transform="translate(8,8) scale(0.667)" fill="${color}">${svgPath}</g>
          </svg>`;
            return L.divIcon({
                html: svg,
                iconSize: hasCount ? [36, 46] : [32, 42],
                iconAnchor: hasCount ? [18, 46] : [16, 42],
                popupAnchor: [0, hasCount ? -46 : -42],
                className: 'hf-map-marker',
            });
        }
        // Group locations by event type
        const typeGroups = {};
        locations.forEach(loc => {
            loc.tags.forEach(tag => {
                if (!typeGroups[tag]) typeGroups[tag] = [];
                typeGroups[tag].push(loc);
            });
        });

        // Calculate center point for each event type
        function getTypeCenter(locs) {
            const avgLat = locs.reduce((s, l) => s + l.lat, 0) / locs.length;
            const avgLng = locs.reduce((s, l) => s + l.lng, 0) / locs.length;
            return [avgLat, avgLng];
        }

        // Build summary markers (one per event type)
        const summaryMarkers = [];
        Object.keys(typeGroups).forEach(tag => {
            const locs = typeGroups[tag];
            const center = getTypeCenter(locs);
            const color = eventColors[tag] || '#f97316';
            const iconPath = eventIcons[tag] || '';
            const count = locs.length;
            const icon = createMarkerIcon(color, iconPath, count);

            const names = locs.map(l => l.name).join('<br>');
            const marker = L.marker(center, {
                    icon: icon
                })
                .bindPopup(`<strong>${tag.charAt(0).toUpperCase() + tag.slice(1)}</strong><br>${count} locations<br><small>${names}</small>`);

            marker._tag = tag;
            summaryMarkers.push(marker);
        });

// Build individual location markers (with name labels)
    const detailMarkers = [];
    locations.forEach(loc => {
        const primaryTag = loc.tags[0] || 'yummy';
        const color = eventColors[primaryTag] || '#f97316';
        const iconPath = eventIcons[primaryTag] || '';
        const icon = createMarkerIcon(color, iconPath, '');

        const marker = L.marker([loc.lat, loc.lng], { icon: icon })
            .bindPopup(`<strong>${loc.name}</strong><br>${loc.address}`)
            .bindTooltip(loc.name, { permanent: true, direction: 'bottom', offset: [0, 10], className: 'hf-map-tooltip' });

        marker._locData = loc;
        detailMarkers.push(marker);
    });

        // Show summary view (default)
        function showSummaryView() {
            detailMarkers.forEach(m => {
                if (map.hasLayer(m)) map.removeLayer(m);
            });
            summaryMarkers.forEach(m => {
                if (!map.hasLayer(m)) m.addTo(map);
            });
        }

        // Show filtered detail view
        function showFilteredView(activeTags) {
            summaryMarkers.forEach(m => {
                if (map.hasLayer(m)) map.removeLayer(m);
            });

            detailMarkers.forEach(marker => {
                const tags = marker._locData.tags;
                const visible = tags.some(t => activeTags.includes(t));

                if (visible) {
                    if (!map.hasLayer(marker)) marker.addTo(map);
                } else {
                    if (map.hasLayer(marker)) map.removeLayer(marker);
                }
            });
        }
        // Filter logic
        const checkboxes = document.querySelectorAll('.hf-filter-card__checkbox');
        const showAllBtn = document.querySelector('.hf-filter-show-all');

        function updateMap() {
            const checked = [...checkboxes].filter(cb => cb.checked);

            if (checked.length === 0) {
                // No checkboxes checked — show summary view
                detailMarkers.forEach(m => {
                    if (map.hasLayer(m)) map.removeLayer(m);
                });
                summaryMarkers.forEach(m => {
                    if (!map.hasLayer(m)) m.addTo(map);
                });
                showAllBtn.classList.remove('is-active');
            } else {
                // Some checked — show detail view for those types
                summaryMarkers.forEach(m => {
                    if (map.hasLayer(m)) map.removeLayer(m);
                });
                const activeTags = checked.map(cb => cb.value);

                detailMarkers.forEach(marker => {
                    const tags = marker._locData.tags;
                    const visible = tags.some(t => activeTags.includes(t));

                    if (visible) {
                        if (!map.hasLayer(marker)) marker.addTo(map);
                    } else {
                        if (map.hasLayer(marker)) map.removeLayer(marker);
                    }
                });

                showAllBtn.classList.toggle('is-active', checked.length === checkboxes.length);
            }
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                updateMap();
            });
        });

        showAllBtn.addEventListener('click', () => {
            const anyChecked = [...checkboxes].some(cb => cb.checked);
            if (anyChecked) {
                // Deselect all — back to summary
                checkboxes.forEach(cb => {
                    cb.checked = false;
                });
            } else {
                // Select all
                checkboxes.forEach(cb => {
                    cb.checked = true;
                });
            }
            updateMap();
        });

        // Start unchecked — show summary view
        checkboxes.forEach(cb => {
            cb.checked = false;
        });
        showSummaryView();
    })();
</script>