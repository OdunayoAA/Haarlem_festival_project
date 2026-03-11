<?php
// Interactive map for Yummy restaurants using Leaflet.js
// Expects $restaurants (array of objects with lat, lng, title/name, address) in scope
$restaurants = $restaurants ?? [];
?>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />

<div class="map-container bg-white shadow-sm p-2 rounded-3">
    <div id="yummy-map" style="height: 400px; border-radius: 0.5rem;"></div>
    <div class="text-center mt-2">
        <small class="text-muted fw-bold">Haarlem Center</small>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
    const map = L.map('yummy-map').setView([52.3873, 4.6462], 14); // Haarlem center

    // OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap',
        maxZoom: 19
    }).addTo(map);

    const restaurants = <?= json_encode(array_values(array_filter(array_map(function ($r) {
        return [
            'lat'     => $r->lat     ?? null,
            'lng'     => $r->lng     ?? null,
            'name'    => $r->title   ?? ($r->name ?? ''),
            'address' => $r->address ?? '',
        ];
    }, $restaurants), fn($x) => $x['lat'] && $x['lng']))) ?>;

    restaurants.forEach(r => {
        L.marker([r.lat, r.lng])
            .addTo(map)
            .bindPopup(`<strong>${r.name}</strong><br>${r.address ?? ''}`);
    });

    if (restaurants.length === 0) {
        L.marker([52.3873, 4.6462])
            .addTo(map)
            .bindPopup('<strong>Haarlem Center</strong>')
            .openPopup();
    }
</script>
