<?php
$data = json_decode($section->content ?? '{}', true) ?: [];

$body  = $data['body'] ?? '';
$lat   = (float) ($data['lat'] ?? 52.3814);
$lng   = (float) ($data['lng'] ?? 4.6368);
$zoom  = (int) ($data['zoom'] ?? 19);
$title = htmlspecialchars($section->title ?? '');
?>

<!-- Leaflet (only load if not already loaded by locations section) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<section class="history-detail-section history-detail-section--location">
    <div class="history-detail-section__inner history-detail-section__inner--reversed">
        <div class="history-detail-section__text">
            <h2 class="history-detail-section__title"><?= nl2br($title) ?></h2>

            <div class="history-detail-section__body">
                <?php foreach (explode("\n", $body) as $line):
                    $line = trim($line);
                    if ($line !== ''):
                ?>
                    <p><?= htmlspecialchars($line) ?></p>
                <?php endif; endforeach; ?>
            </div>
        </div>

        
        <div class="history-detail-section__media">
            <div class="history-detail-section__map-wrap" id="detailMapWrap">
                <div id="historyDetailMap" style="width: 100%; height: 100%; min-height: 350px; border-radius: 12px;"></div>
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    const map = L.map('historyDetailMap').setView([<?= $lat ?>, <?= $lng ?>], <?= $zoom ?>);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a>',
        maxZoom: 19,
    }).addTo(map);

    L.marker([<?= $lat ?>, <?= $lng ?>])
        .addTo(map)
        .bindPopup('<?= addslashes($title) ?>')
        .openPopup();
})();
</script>
