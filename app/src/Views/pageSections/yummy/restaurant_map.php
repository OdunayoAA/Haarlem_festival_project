<?php
$restaurants = $restaurants ?? [];
$mapData = array_values(array_filter(array_map(fn($r) => [
    'lat'     => $r->lat     ?? null,
    'lng'     => $r->lng     ?? null,
    'name'    => $r->title   ?? ($r->name ?? ''),
    'address' => $r->address ?? '',
], $restaurants), fn($x) => $x['lat'] && $x['lng']));
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">

<div class="bg-white shadow-sm p-2 rounded-3">
    <div id="yummy-map" style="height:320px; border-radius:.5rem;"></div>
    <p class="text-center text-muted small mt-2 mb-0">Haarlem Center</p>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
const map = L.map('yummy-map').setView([52.3873, 4.6462], 14);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap',
    maxZoom: 19
}).addTo(map);

const spots = <?= json_encode($mapData) ?>;

if (spots.length === 0) {
    L.marker([52.3873, 4.6462]).addTo(map).bindPopup('<strong>Haarlem Center</strong>').openPopup();
} else {
    spots.forEach(r => {
        L.marker([r.lat, r.lng]).addTo(map).bindPopup(`<strong>${r.name}</strong><br>${r.address}`);
    });
}
</script>
