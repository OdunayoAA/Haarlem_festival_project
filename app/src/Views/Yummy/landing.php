<?php
// Views/Yummy/landing.php
$title = ($page->title ?? 'Yummy') . ' – Haarlem Festival';
$css   = '/css/yummy/homePage.css';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>
<main class="flex-grow-1" id="mainContent" tabindex="-1">
    <?php foreach ($page->sections as $section): ?>
        <?php
        $yummyView  = __DIR__ . "/sections/{$section->sectionType}.php";
        $sharedView = __DIR__ . "/../partials/sections/{$section->sectionType}.php";
        $view = is_file($yummyView) ? $yummyView : (is_file($sharedView) ? $sharedView : null);

        if ($view) {
            $data = $section->data;
            include $view;
        }
        ?>
    <?php endforeach; ?>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>