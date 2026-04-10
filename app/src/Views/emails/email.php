<?php

/** @var \App\ViewModels\Mail\EmailMessageViewModel $viewModel */

$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<div style="font-family: Arial, sans-serif; line-height: 1.5; color: #1f2937;">
    <h2 style="margin: 0 0 12px;"><?= $escape($viewModel->title) ?></h2>

    <?php if ($viewModel->intro !== ''): ?>
    <p style="margin: 0 0 12px;"><?= $escape($viewModel->intro) ?></p>
    <?php endif; ?>

    <?php if ($viewModel->name !== null && $viewModel->name !== ''): ?>
    <p style="margin: 0 0 16px;">Hi <strong><?= $escape($viewModel->name) ?></strong>,</p>
    <?php endif; ?>

    <?php if ($viewModel->orderId !== null || $viewModel->totalAmount !== null): ?>
    <table style="border-collapse: collapse; width: 100%; max-width: 520px; margin-bottom: 16px;">
        <?php if ($viewModel->orderId !== null && $viewModel->orderId !== ''): ?>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; width: 160px;">Order</td>
            <td style="padding: 6px 0;"><strong><?= $escape($viewModel->orderId) ?></strong></td>
        </tr>
        <?php endif; ?>

        <?php if ($viewModel->totalAmount !== null && $viewModel->totalAmount !== ''): ?>
        <tr>
            <td style="padding: 6px 0; color: #6b7280;">Total</td>
            <td style="padding: 6px 0;"><?= $escape($viewModel->totalAmount) ?></td>
        </tr>
        <?php endif; ?>
    </table>
    <?php endif; ?>

    <?php if ($viewModel->link !== null && $viewModel->link !== ''): ?>
    <p style="margin: 0 0 14px;">
        <a href="<?= $escape($viewModel->link) ?>" style="display: inline-block; padding: 10px 14px; background: #111827; color: #ffffff; text-decoration: none; border-radius: 8px;">
            <?= $escape($viewModel->buttonLabel) ?>
        </a>
    </p>

    <p style="margin: 0 0 12px; color: #6b7280; font-size: 12px;">
        If the button does not work, open this link in your browser:<br>
        <?= $escape($viewModel->link) ?>
    </p>
    <?php endif; ?>

    <?php if ($viewModel->note !== ''): ?>
    <p style="margin: 0 0 12px; color: #6b7280;"><?= $escape($viewModel->note) ?></p>
    <?php endif; ?>

    <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 18px 0;">

    <p style="margin: 0; color: #6b7280; font-size: 12px;">Copyright <?= $escape($viewModel->year) ?> Haarlem Festival</p>
</div>
