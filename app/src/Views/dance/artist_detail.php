<?php

/** @var \App\ViewModels\Dance\DanceArtistDetailPageViewModel $viewModel */

$title = $viewModel->title;
$css = $viewModel->css;
$viewFolder = $viewModel->viewFolder;
$page = $viewModel->data->page;
$artist = $viewModel->data->artist;
$albums = $viewModel->data->albums;
$media = $viewModel->data->media;
$schedule = $viewModel->data->schedule;
$stats = $viewModel->data->stats;

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<div class="dance-artist-page">
    <main class="<?= htmlspecialchars($viewModel->mainClass, ENT_QUOTES, 'UTF-8') ?>" id="mainContent" tabindex="-1">
        <?php require __DIR__ . '/../partials/page_sections.php'; ?>
    </main>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
