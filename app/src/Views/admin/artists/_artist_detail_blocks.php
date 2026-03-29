<?php

/** @var \App\ViewModels\Admin\Artists\ArtistFormViewModel $viewModel */

if ($viewModel->detailPageBlocks === []) {
    return;
}
?>

<section class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="mb-3">
            <h2 class="h4 mb-1">Dance Detail Page Content</h2>
            <p class="text-muted mb-0">Edit the real Dance artist detail-page blocks here. Public artist pages update from these saved values.</p>
        </div>

        <?php foreach ($viewModel->detailPageBlocks as $block): ?>
        <?php require __DIR__ . '/../pages/_block.php'; ?>
        <?php endforeach; ?>
    </div>
</section>
