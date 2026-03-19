<?php
/** @var \App\Models\Page $page */
$title      = $page->title ?: 'Jazz - Haarlem Festival';
$css        = '/css/jazz/jazz.css';
$viewFolder = $viewFolder ?? 'jazz';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../shared/alerts.php';
?>

<main class="jazz">
    <?php require __DIR__ . '/../partials/page_sections.php'; ?>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
