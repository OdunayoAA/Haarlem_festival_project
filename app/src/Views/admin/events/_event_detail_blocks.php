<?php

/** @var \App\ViewModels\Admin\Events\EventFormViewModel $viewModel */

if ($viewModel->detailPageBlocks === []) {
    return;
}
?>

<section class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="mb-3">
            <h2 class="h4 mb-1">Detail Page Content</h2>
            <p class="text-muted mb-0">These blocks edit the real detail-page content that the public event page renders.</p>
        </div>

        <?php foreach ($viewModel->detailPageBlocks as $block): ?>
        <?php require __DIR__ . '/../pages/_block.php'; ?>
        <?php endforeach; ?>
    </div>
</section>
