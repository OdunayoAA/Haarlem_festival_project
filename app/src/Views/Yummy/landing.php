<?php
// Views/Yummy/landing.php
/** @var \App\Models\Page $page */
$title      = ($page->title ?? 'Yummy') . ' – Haarlem Festival';
$css        = '/css/yummy/homePage.css';
$viewFolder = $viewFolder ?? 'yummy';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>
<main class="flex-grow-1" id="mainContent" tabindex="-1">
    <?php require __DIR__ . '/../partials/page_sections.php'; ?>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
