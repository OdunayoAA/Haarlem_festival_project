<?php

/** @var \App\ViewModels\Admin\Events\EventFormViewModel $viewModel */
/** @var string $csrfToken */

$renderSelectOptions = static function (array $options, string $selectedValue): string {
    $html = '';

    foreach ($options as $option) {
        $html .= '<option value="' . htmlspecialchars($option->value) . '"' . ($option->value === $selectedValue ? ' selected' : '') . '>'
            . htmlspecialchars($option->label)
            . '</option>';
    }

    return $html;
};
?>

<?php if ($viewModel->formError !== ''): ?>
<div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
<?php endif; ?>

<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

<?php require __DIR__ . '/_event_basics.php'; ?>
<?php require __DIR__ . '/_event_detail_media.php'; ?>
<?php require __DIR__ . '/_event_detail_blocks.php'; ?>
<?php require __DIR__ . '/_event_sessions.php'; ?>
<?php require __DIR__ . '/_event_passes.php'; ?>
