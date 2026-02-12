<?php

/**
 * Supported types:
 * - reset
 * - verify
 * - ticket
 * - ticket_update
 *
 * Variables:
 * @var string      $type
 * @var string|null $link
 *
 * Ticket vars (used for ticket/ticket_update):
 * @var string|null $name
 * @var string|null $event
 * @var string|null $date
 * @var string|null $location
 * @var string|null $ticketType
 * @var string|null $quantity
 * @var string|null $orderId
 */

$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');

$meta = [
  'reset' => [
    'title' => 'Reset your password',
    'intro' => 'You requested a password reset for your Haarlem Festival account.',
    'note'  => "If you didn't request this, you can ignore this email.",
    'btn'   => ['text' => 'Reset password', 'bg' => '#0d6efd'],
  ],
  'verify' => [
    'title' => 'Verify your email',
    'intro' => 'Please verify your email to activate your Haarlem Festival account.',
    'note'  => 'This link expires in 24 hours.',
    'btn'   => ['text' => 'Verify email', 'bg' => '#198754'],
  ],
  'ticket' => [
    'title' => '🎟️ Ticket confirmation',
    'intro' => 'Thanks for your purchase! Here are your ticket details.',
    'note'  => 'Keep this email for your records.',
    'btn'   => ['text' => 'View ticket', 'bg' => '#6f42c1'], // purple
  ],
  'ticket_update' => [
    'title' => '🔄 Ticket update',
    'intro' => 'Your ticket information has been updated.',
    'note'  => 'If you did not request this change, please contact support.',
    'btn'   => ['text' => 'View ticket', 'bg' => '#6f42c1'],
  ],
];

$title = $meta[$type]['title'] ?? 'Haarlem Festival';
$intro = $meta[$type]['intro'] ?? '';
$note  = $meta[$type]['note']  ?? '';
$btn   = $meta[$type]['btn']   ?? ['text' => 'Open link', 'bg' => '#0d6efd'];

// ticket fields (safe defaults)
$name       = $name       ?? null;
$event      = $event      ?? null;
$date       = $date       ?? null;
$location   = $location   ?? null;
$ticketType = $ticketType ?? null;
$quantity   = $quantity   ?? null;
$orderId    = $orderId    ?? null;

$isAuthEmail   = in_array($type, ['reset', 'verify'], true);
$isTicketEmail = in_array($type, ['ticket', 'ticket_update'], true);
?>
<div style="font-family:Arial,sans-serif;line-height:1.5">
    <h2 style="margin:0 0 10px"><?= $e($title) ?></h2>

    <?php if ($intro !== ''): ?>
    <p><?= $e($intro) ?></p>
    <?php endif; ?>

    <?php if ($isTicketEmail): ?>
    <p>Hi <b><?= $e($name ?: 'there') ?></b>,</p>

    <table style="border-collapse:collapse;width:100%;max-width:520px">
        <?php if ($orderId): ?>
        <tr>
            <td style="padding:6px 0;color:#666">Order ID</td>
            <td style="padding:6px 0"><b><?= $e($orderId) ?></b></td>
        </tr>
        <?php endif; ?>

        <?php if ($event): ?>
        <tr>
            <td style="padding:6px 0;color:#666">Event</td>
            <td style="padding:6px 0"><b><?= $e($event) ?></b></td>
        </tr>
        <?php endif; ?>

        <?php if ($date): ?>
        <tr>
            <td style="padding:6px 0;color:#666">Date</td>
            <td style="padding:6px 0"><?= $e($date) ?></td>
        </tr>
        <?php endif; ?>

        <?php if ($location): ?>
        <tr>
            <td style="padding:6px 0;color:#666">Location</td>
            <td style="padding:6px 0"><?= $e($location) ?></td>
        </tr>
        <?php endif; ?>

        <?php if ($ticketType): ?>
        <tr>
            <td style="padding:6px 0;color:#666">Ticket</td>
            <td style="padding:6px 0"><?= $e($ticketType) ?></td>
        </tr>
        <?php endif; ?>

        <?php if ($quantity): ?>
        <tr>
            <td style="padding:6px 0;color:#666">Quantity</td>
            <td style="padding:6px 0"><?= $e($quantity) ?></td>
        </tr>
        <?php endif; ?>
    </table>
    <?php endif; ?>

    <?php if (!empty($link)): ?>
    <p style="margin-top:14px">
        <a style="display:inline-block;padding:10px 14px;background:<?= $e($btn['bg']) ?>;color:#fff;text-decoration:none;border-radius:8px"
            href="<?= $e($link) ?>">
            <?= $e($btn['text']) ?>
        </a>
    </p>

    <p style="color:#666;font-size:12px;margin-top:10px">
        If the button doesn’t work, copy and paste this link into your browser:<br>
        <span><?= $e($link) ?></span>
    </p>
    <?php endif; ?>

    <?php if ($note !== ''): ?>
    <p style="color:#666;margin-top:12px"><?= $e($note) ?></p>
    <?php endif; ?>

    <hr style="border:none;border-top:1px solid #eee;margin:18px 0">

    <p style="color:#666;font-size:12px;margin:0">
        © <?= date('Y') ?> Haarlem Festival
    </p>
</div>