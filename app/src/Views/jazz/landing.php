<?php
/** @var \App\Models\Page $page */

$title = $page->title ?: 'Jazz - Haarlem Festival';
$css   = '/css/jazz/jazz.css';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
require __DIR__ . '/../shared/alerts.php';
?>

<main class="jazz">
      <?php foreach ($page->sections as $section): ?>
      <?php
            if (!$section->isVisible) {
                continue;
            }

            $sectionFile = __DIR__ . '/sections/' . str_replace('_', '-', $section->sectionType) . '.php';
            $data = $section->data ?? [];

            if (file_exists($sectionFile)) {
                require $sectionFile;
            }
        ?>
      <?php endforeach; ?>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>