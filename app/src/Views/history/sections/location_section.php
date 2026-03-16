<?php
/* ------------------------------------------------------------------
   PARTIAL: location_section.php
   Used by: Detail pages — Section 5 (text left, map right)
   $section->title    → "Information about Location"
   $section->content  → body text
   $section->labelText → JSON with lat, lng, zoom
   $data['location']  → location row from locations table
   ------------------------------------------------------------------ */

// Decode map coordinates from labelText
$coords = history_decode_content($section->labelText ?? '');
$lat    = $coords['lat']  ?? ($data['location']['lat']  ?? 52.3813);
$lng    = $coords['lng']  ?? ($data['location']['lng']  ?? 4.6368);
$zoom   = $coords['zoom'] ?? 16;

// Unique map ID per page to avoid conflicts
$mapId  = 'detail-map-' . uniqid();
?>

<!-- =====================================================================
     DETAIL SECTION 5 — LOCATION INFO
     ===================================================================== -->
<section class="detail-section">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Left — title and body -->
      <div class="col-12 col-md-6">
        <div class="detail-text-block">

          <h2 class="detail-section-title">
            <?= nl2br(htmlspecialchars($section->title ?? '')) ?>
          </h2>

          <div class="detail-body-bordered">
            <?= nl2br(htmlspecialchars($section->content ?? '')) ?>
          </div>

        </div>
      </div>

      <!-- Right — Leaflet map -->
      <div class="col-12 col-md-6">
        <div class="detail-map" id="<?= $mapId ?>"></div>
      </div>

    </div>
  </div>
</section>


<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Leaflet map for this location -->
<script>
  (function() {
    const detailMap = L.map('<?= $mapId ?>').setView(
      [<?= (float) $lat ?>, <?= (float) $lng ?>],
      <?= (int) $zoom ?>
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
      maxZoom: 19,
    }).addTo(detailMap);

    const detailMarkerIcon = L.divIcon({
      className: '',
      html: `<svg width="28" height="36" viewBox="0 0 24 32" xmlns="http://www.w3.org/2000/svg">
               <path d="M12 0C7.589 0 4 3.589 4 8c0 7 8 16 8 16s8-9 8-16c0-4.411-3.589-8-8-8z"
                     fill="#FFBD7B" stroke="#24140C" stroke-width="1.2"/>
               <circle cx="12" cy="8" r="3" fill="#24140C"/>
             </svg>`,
      iconSize: [28, 36],
      iconAnchor: [14, 36],
      popupAnchor: [0, -36],
    });

    L.marker(
      [<?= (float) $lat ?>, <?= (float) $lng ?>],
      { icon: detailMarkerIcon }
    ).addTo(detailMap);
  })();
</script>