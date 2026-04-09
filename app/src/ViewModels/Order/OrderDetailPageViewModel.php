<?php

namespace App\ViewModels\Order;

use App\Models\Commerce\Order\UserOrderDetail;

final class OrderDetailPageViewModel
{
    /**
     * @param OrderSummaryLineViewModel[] $lines
     * @param OrderTicketReferenceViewModel[] $tickets
     */
    public function __construct(
        public readonly string $title,
        public readonly array $css,
        public readonly int $orderId,
        public readonly string $statusLabel,
        public readonly string $createdAtLabel,
        public readonly string $totalAmountLabel,
        public readonly string $paymentMethodLabel,
        public readonly string $paymentStatusLabel,
        public readonly string $paymentDueAtLabel,
        public readonly bool $canRetryPayment,
        public readonly array $lines,
        public readonly array $tickets,
    ) {}

    /**
     * Maps one user-owned order detail into the order detail page viewmodel.
     */
    public static function fromOrder(UserOrderDetail $order): self
    {
        return new self(
            title: 'Order ' . $order->orderId,
            css: ['/css/styles.css'],
            orderId: $order->orderId,
            statusLabel: self::statusLabel($order),
            createdAtLabel: self::formatDate($order->createdAt),
            totalAmountLabel: 'EUR ' . number_format($order->totalAmount, 2),
            paymentMethodLabel: self::paymentMethodLabel($order->paymentMethod),
            paymentStatusLabel: self::paymentStatusLabel($order->paymentStatus),
            paymentDueAtLabel: self::formatDate($order->paymentDueAt),
            canRetryPayment: $order->canRetryPayment,
            lines: array_map(
                static fn($line): OrderSummaryLineViewModel => OrderSummaryLineViewModel::fromLine($line),
                $order->lines
            ),
            tickets: array_map(
                static fn($ticket): OrderTicketReferenceViewModel => OrderTicketReferenceViewModel::fromReference($ticket),
                $order->tickets
            ),
        );
    }

    /**
     * Converts the stored order and payment state into the user-facing status label.
     */
    private static function statusLabel(UserOrderDetail $order): string
    {
        if ($order->status === 'paid') {
            return 'PAID';
        }

        if ($order->status === 'cancelled') {
            return 'CANCELLED';
        }

        return $order->status === 'pending' ? 'PAYMENT PENDING' : 'ORDER';
    }

    /**
     * Formats one stored timestamp for the order detail page.
     */
    private static function formatDate(?string $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return (new \DateTimeImmutable($value))->format('d M Y H:i');
    }

    /**
     * Formats the payment method for the order detail summary.
     */
    private static function paymentMethodLabel(?string $value): string
    {
        if ($value === null || $value === '') {
            return 'Not started';
        }

        return strtoupper(str_replace('_', ' ', $value));
    }

    /**
     * Formats the payment status for the order detail summary.
     */
    private static function paymentStatusLabel(?string $value): string
    {
        if ($value === null || $value === '') {
            return 'Not started';
        }

        return strtoupper($value);
    }
}
