<?php
/** @var \App\Models\PageSection $section */

use App\ViewModels\History\HistoryDetailLocationViewModel;

$vm = HistoryDetailLocationViewModel::fromSection($section);
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<section class="history-detail-section">
    <div class="history-detail-section__inner">
        <div class="history-detail-section__text">
            <h2 class="history-detail-section__title"><?= nl2br(htmlspecialchars($vm->title, ENT_QUOTES, 'UTF-8')) ?></h2>
            <div class="history-detail-section__body history-detail-section__body--bordered">
                <?php foreach ($vm->bodyLines() as $line): ?>
                    <p><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="history-detail-section__media">
            <div class="history-detail-section__map-wrap">
                <div id="historyDetailMap" style="width:100%;height:100%;min-height:350px;border-radius:12px;"></div>
            </div>
        </div>
    </div>
</section>

<script>
(function() {
    const map = L.map('historyDetailMap').setView([<?= $vm->lat ?>, <?= $vm->lng ?>], <?= $vm->zoom ?>);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a>',
        maxZoom: 19,
    }).addTo(map);
    L.marker([<?= $vm->lat ?>, <?= $vm->lng ?>])
        .addTo(map)
        .bindPopup('<?= addslashes($vm->title) ?>')
        .openPopup();
})();
</script>