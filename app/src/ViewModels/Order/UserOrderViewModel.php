<?php

namespace App\ViewModels\Order;

use App\Models\Commerce\Order\UserOrder;

final class UserOrderViewModel
{
    /**
     * @param CartLineViewModel[] $lines
     */
    public function __construct(
        public readonly int $orderId,
        public readonly string $statusLabel,
        public readonly string $createdAtLabel,
        public readonly string $totalAmountLabel,
        public readonly string $detailHref,
        public readonly array $lines,
    ) {}

    /**
     * Maps one user order into the program page viewmodel row.
     */
    public static function fromOrder(UserOrder $order): self
    {
        return new self(
            orderId: $order->orderId,
            statusLabel: strtoupper($order->status),
            createdAtLabel: self::formatDate($order->createdAt),
            totalAmountLabel: 'EUR ' . number_format($order->totalAmount, 2),
            detailHref: '/orders/' . $order->orderId,
            lines: array_map(
                static fn($line): CartLineViewModel => CartLineViewModel::fromLine($line),
                $order->lines
            ),
        );
    }

    /**
     * Formats the stored order timestamp for the program page.
     */
    private static function formatDate(string $value): string
    {
        if ($value === '') {
            return '';
        }

        return (new \DateTimeImmutable($value))->format('d M Y H:i');
    }
}