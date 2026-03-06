<?php

$title = ($page->title ?? 'Yummy') . ' - Haarlem Festival';
$css   = '/css/yummy/homePage.css';

// Views directory: app/src/Views
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';

?>

<main class="flex-grow-1" id="mainContent" tabindex="-1">
<?php foreach ($page->sections as $section): ?>
    <?php
    $type = $section->sectionType;
    $view = __DIR__ . "/sections/{$type}.php";
    if (is_file($view)) {
        $data = $section->data; // shortcut for partials
        include $view;
    }
    ?>
<?php endforeach; ?>

</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
