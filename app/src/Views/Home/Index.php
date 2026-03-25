<?php

/** @var \App\ViewModels\Homepage\HomepagePageViewModel $viewModel */

$title = $viewModel->title;
$css = $viewModel->css;
$page = $viewModel->page;
$viewFolder = $viewModel->viewFolder;
$mainClass = $viewModel->mainClass;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>
<main class="<?= htmlspecialchars($mainClass, ENT_QUOTES, 'UTF-8') ?>" id="mainContent" tabindex="-1">
    <div class="hf-wrap">
        <?php require __DIR__ . '/../partials/page_sections.php'; ?>
    </div>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
