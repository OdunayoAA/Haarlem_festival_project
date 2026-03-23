<?php
/**
 * Supported types:
 * - reset
 * - verify
 * - password_change
 * - order_pending
 * - order_paid
 *
 * Variables:
 * @var string $type
 * @var string|null $link
 * @var string|null $name
 * @var string|null $orderId
 * @var string|null $totalAmount
 * @var string|null $paymentDueAt
 */

$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$meta = [
    'reset' => [
        'title' => 'Reset your password',
        'intro' => 'You requested a password reset for your Haarlem Festival account.',
        'button' => 'Reset password',
        'note' => 'If you did not request this, you can ignore this email.',
    ],
    'verify' => [
        'title' => 'Verify your email',
        'intro' => 'Please verify your email to activate your Haarlem Festival account.',
        'button' => 'Verify email',
        'note' => 'This link expires in 24 hours.',
    ],
    'password_change' => [
        'title' => 'Verify your password change',
        'intro' => 'Confirm this request to apply the new password to your Haarlem Festival account.',
        'button' => 'Confirm password change',
        'note' => 'If you did not request this, you can ignore this email and your current password will stay active.',
    ],
    'order_pending' => [
        'title' => 'Order received',
        'intro' => 'Your order has been placed and is waiting for payment.',
        'button' => 'Open order',
        'note' => 'You can return and pay this order within 24 hours.',
    ],
    'order_paid' => [
        'title' => 'Payment confirmed',
        'intro' => 'Your payment was successful. Your order is now confirmed.',
        'button' => 'View order',
        'note' => 'Keep this email for your records.',
    ],
];

$title = $meta[$type]['title'] ?? 'Haarlem Festival';
$intro = $meta[$type]['intro'] ?? '';
$button = $meta[$type]['button'] ?? 'Open';
$note = $meta[$type]['note'] ?? '';
$name = $name ?? null;
$link = $link ?? null;
$orderId = $orderId ?? null;
$totalAmount = $totalAmount ?? null;
$paymentDueAt = $paymentDueAt ?? null;
?>
<div style="font-family: Arial, sans-serif; line-height: 1.5; color: #1f2937;">
    <h2 style="margin: 0 0 12px;"><?= $escape($title) ?></h2>

    <?php if ($intro !== ''): ?>
    <p style="margin: 0 0 12px;"><?= $escape($intro) ?></p>
    <?php endif; ?>

    <?php if ($name !== null && $name !== ''): ?>
    <p style="margin: 0 0 16px;">Hi <strong><?= $escape($name) ?></strong>,</p>
    <?php endif; ?>

    <?php if ($orderId !== null || $totalAmount !== null || $paymentDueAt !== null): ?>
    <table style="border-collapse: collapse; width: 100%; max-width: 520px; margin-bottom: 16px;">
        <?php if ($orderId !== null && $orderId !== ''): ?>
        <tr>
            <td style="padding: 6px 0; color: #6b7280; width: 160px;">Order</td>
            <td style="padding: 6px 0;"><strong>#<?= $escape($orderId) ?></strong></td>
        </tr>
        <?php endif; ?>

        <?php if ($totalAmount !== null && $totalAmount !== ''): ?>
        <tr>
            <td style="padding: 6px 0; color: #6b7280;">Total</td>
            <td style="padding: 6px 0;"><?= $escape($totalAmount) ?></td>
        </tr>
        <?php endif; ?>

        <?php if ($paymentDueAt !== null && $paymentDueAt !== ''): ?>
        <tr>
            <td style="padding: 6px 0; color: #6b7280;">Pay before</td>
            <td style="padding: 6px 0;"><?= $escape($paymentDueAt) ?></td>
        </tr>
        <?php endif; ?>
    </table>
    <?php endif; ?>

    <?php if ($link !== null && $link !== ''): ?>
    <p style="margin: 0 0 14px;">
        <a href="<?= $escape($link) ?>" style="display: inline-block; padding: 10px 14px; background: #111827; color: #ffffff; text-decoration: none; border-radius: 8px;">
            <?= $escape($button) ?>
        </a>
    </p>

    <p style="margin: 0 0 12px; color: #6b7280; font-size: 12px;">
        If the button does not work, open this link in your browser:<br>
        <?= $escape($link) ?>
    </p>
    <?php endif; ?>

    <?php if ($note !== ''): ?>
    <p style="margin: 0 0 12px; color: #6b7280;"><?= $escape($note) ?></p>
    <?php endif; ?>

    <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 18px 0;">

    <p style="margin: 0; color: #6b7280; font-size: 12px;">Copyright <?= date('Y') ?> Haarlem Festival</p>
</div>
