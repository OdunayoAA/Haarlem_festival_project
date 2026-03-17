<?php
$title = $page->title ?: 'Dance - Haarlem Festival';
$css = '/css/dance/dance.css';
$viewFolder = 'dance';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="flex-grow-1" id="mainContent" tabindex="-1">
    <?php require __DIR__ . '/../partials/page_sections.php'; ?>
</main>

<script src="/js/dance-popup.js"></script>
<script src="/js/dance.js"></script>

<?php require __DIR__ . '/../partials/footer.php'; ?>