<?php

/** @var \App\ViewModels\Admin\Artists\ArtistFormViewModel $viewModel */
/** @var string $csrfToken */

?>

<?php if ($viewModel->formError !== ''): ?>
<div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
<?php endif; ?>

<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
<?php if ($viewModel->id !== null): ?>
<input type="hidden" name="artist_id" value="<?= (int) $viewModel->id ?>">
<?php endif; ?>

<?php require __DIR__ . '/_artist_basics.php'; ?>
<?php require __DIR__ . '/_artist_media.php'; ?>
<?php require __DIR__ . '/_artist_detail_blocks.php'; ?>
<?php require __DIR__ . '/_artist_albums.php'; ?>
<?php require __DIR__ . '/_artist_stats.php'; ?>
