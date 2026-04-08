<?php

/** @var \App\ViewModels\Admin\Pages\PageEditorViewModel $viewModel */

?>

<?php if ($viewModel->showFestivalPassEditor): ?>
<section class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="h4 mb-1">Festival Passes</h2>
                <p class="text-muted mb-0"><?= htmlspecialchars($viewModel->festivalPassNotice) ?></p>
            </div>
            <button type="button" class="btn btn-outline-primary" data-add-pass>Add Pass</button>
        </div>

        <div class="d-flex flex-column gap-3" data-pass-list data-next-index="<?= count($viewModel->festivalPasses) ?>">
            <?php foreach ($viewModel->festivalPasses as $passIndex => $festivalPass): ?>
            <?php
            $passFieldIndex = (string) $passIndex;
            $passDisplayIndex = $passIndex + 1;
            $passFieldName = 'festival_passes';
            require __DIR__ . '/../events/_pass_item.php';
            ?>
            <?php endforeach; ?>
        </div>

        <template data-pass-template>
            <?php
            $festivalPass = $viewModel->emptyFestivalPass;
            $passFieldIndex = '__INDEX__';
            $passDisplayIndex = 1;
            $passFieldName = 'festival_passes';
            require __DIR__ . '/../events/_pass_item.php';
            ?>
        </template>
    </div>
</section>
<?php endif; ?>
