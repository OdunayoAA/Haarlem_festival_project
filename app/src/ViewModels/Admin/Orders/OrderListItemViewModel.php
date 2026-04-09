<?php

namespace App\ViewModels\Admin\Orders;

use App\Models\Admin\Order\AdminOrderSummary;

final class OrderListItemViewModel
{
    public function __construct(
        public readonly int $orderId,
        public readonly string $userName,
        public readonly string $userEmail,
        public readonly string $statusLabel,
        public readonly string $createdAtLabel,
        public readonly int $itemCount,
        public readonly string $totalAmountLabel,
        public readonly string $detailUrl,
    ) {}

    /**
     * Maps one admin order summary into the order-library row viewmodel.
     */
    public static function fromSummary(AdminOrderSummary $summary): self
    {
        return new self(
            orderId: $summary->orderId,
            userName: $summary->userName,
            userEmail: $summary->userEmail,
            statusLabel: strtoupper($summary->status),
            createdAtLabel: self::formatDate($summary->createdAt),
            itemCount: $summary->itemCount,
            totalAmountLabel: 'EUR ' . number_format($summary->totalAmount, 2),
            detailUrl: '/admin/orders/' . $summary->orderId,
        );
    }

    /**
     * Formats the stored order timestamp for the admin order library.
     */
    private static function formatDate(string $value): string
    {
        return $value !== '' ? (new \DateTimeImmutable($value))->format('d M Y H:i') : '';
    }
}