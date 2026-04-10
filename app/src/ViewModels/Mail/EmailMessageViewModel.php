<?php

namespace App\ViewModels\Mail;

final class EmailMessageViewModel
{
    public function __construct(
        public readonly string $title,
        public readonly string $intro,
        public readonly string $buttonLabel,
        public readonly string $note,
        public readonly ?string $name,
        public readonly ?string $link,
        public readonly ?string $orderId,
        public readonly ?string $totalAmount,
        public readonly string $year,
    ) {}

    public static function fromTemplateVars(array $vars): self
    {
        $meta = self::messageMeta((string) ($vars['type'] ?? ''));

        return new self(
            title: $meta['title'],
            intro: $meta['intro'],
            buttonLabel: $meta['button'],
            note: $meta['note'],
            name: self::optionalString($vars['name'] ?? null),
            link: self::optionalString($vars['link'] ?? null),
            orderId: self::optionalString($vars['orderId'] ?? null),
            totalAmount: self::optionalString($vars['totalAmount'] ?? null),
            year: date('Y'),
        );
    }

    private static function messageMeta(string $type): array
    {
        return match ($type) {
            'reset' => ['title' => 'Reset your password', 'intro' => 'You requested a password reset for your Haarlem Festival account.', 'button' => 'Reset password', 'note' => 'If you did not request this, you can ignore this email.'],
            'verify' => ['title' => 'Verify your email', 'intro' => 'Please verify your email to activate your Haarlem Festival account.', 'button' => 'Verify email', 'note' => 'This link expires in 24 hours.'],
            'password_change' => ['title' => 'Verify your password change', 'intro' => 'Confirm this request to apply the new password to your Haarlem Festival account.', 'button' => 'Confirm password change', 'note' => 'If you did not request this, you can ignore this email and your current password will stay active.'],
            'order_paid' => ['title' => 'Payment confirmed', 'intro' => 'Your payment was successful. Your order is now confirmed.', 'button' => 'View order', 'note' => 'Keep this email for your records.'],
            default => ['title' => 'Haarlem Festival', 'intro' => '', 'button' => 'Open', 'note' => ''],
        };
    }

    private static function optionalString(mixed $value): ?string
    {
        return $value === null ? null : (string) $value;
    }
}
