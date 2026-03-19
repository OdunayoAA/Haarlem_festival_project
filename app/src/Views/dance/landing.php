<?php
$title = $page->title ?: 'Dance - Haarlem Festival';
$css = '/css/dance/dance.css';
$viewFolder = 'dance';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>
<script src="/js/dance-popup.js"></script>

<main class="flex-grow-1" id="mainContent" tabindex="-1">
    <?php require __DIR__ . '/../partials/page_sections.php'; ?>
</main>

<div class="dance-dj-popup" id="danceDjPopup" hidden>
    <div class="dance-dj-popup__backdrop"></div>

    <div class="dance-dj-popup__dialog">
        <button type="button" class="dance-dj-popup__close" id="danceDjPopupClose">×</button>
        <h2 class="dance-dj-popup__title">Select DJ</h2>
        <div class="dance-dj-popup__grid" id="danceDjPopupGrid"></div>
    </div>
</div>

<script src="/js/dance-program.js"></script>


<?php require __DIR__ . '/../partials/footer.php'; ?>