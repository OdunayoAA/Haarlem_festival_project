<?php
/** @var \App\Models\Page $page */
$title      = $page->title ?: 'History - Haarlem Festival';
$css        = '/css/history/history.css';
$viewFolder = $viewFolder ?? 'history';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>
<main class="flex-grow-1" id="mainContent" tabindex="-1">
    <?php require __DIR__ . '/../partials/page_sections.php'; ?>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
