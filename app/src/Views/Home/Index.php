<?php

/** @var \App\Models\Page $page */

$title = $page->title ?? 'Haarlem Festival';
$css = '/css/homepage/index.css';
$viewFolder = $viewFolder ?? 'home';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main class="pt-0 pb-4 flex-grow-1" id="mainContent" tabindex="-1">
    <div class="container hf-wrap">
        <?php require __DIR__ . '/../partials/page_sections.php'; ?>
    </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>