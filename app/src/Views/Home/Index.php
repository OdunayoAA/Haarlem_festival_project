<?php
/** @var \App\Models\Page $page */
$title      = ($page->title ?? 'Haarlem Festival') . ' – Haarlem Festival';
$css        = '/css/homepage/index.css';
$viewFolder = $viewFolder ?? 'home';
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>
<main class="flex-grow-1" id="mainContent" tabindex="-1">
    <?php require __DIR__ . '/../partials/page_sections.php'; ?>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
