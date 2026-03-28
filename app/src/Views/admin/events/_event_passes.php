<?php

/** @var \App\ViewModels\Admin\Events\EventFormViewModel $viewModel */

?>

<section class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="h4 mb-1">Festival Passes</h2>
                <p class="text-muted mb-0"><?= htmlspecialchars($viewModel->sharedPassNotice) ?></p>
            </div>
            <?php if ($viewModel->showPassManager): ?>
            <button type="button" class="btn btn-outline-primary" data-add-pass>Add Pass</button>
            <?php endif; ?>
        </div>

        <?php if ($viewModel->showPassManager): ?>
        <div class="d-flex flex-column gap-3" data-pass-list data-next-index="<?= count($viewModel->passes) ?>">
            <?php foreach ($viewModel->passes as $passIndex => $festivalPass): ?>
            <?php
            $passFieldIndex = (string) $passIndex;
            $passDisplayIndex = $passIndex + 1;
            require __DIR__ . '/_pass_item.php';
            ?>
            <?php endforeach; ?>
        </div>

        <template data-pass-template>
            <?php
            $festivalPass = $viewModel->emptyPass;
            $passFieldIndex = '__INDEX__';
            $passDisplayIndex = 1;
            require __DIR__ . '/_pass_item.php';
            ?>
        </template>
        <?php else: ?>
        <div class="alert alert-secondary mb-0">Create the event first, then come back here to edit the shared festival passes for its event type.</div>
        <?php endif; ?>
    </div>
</section>
