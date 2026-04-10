<?php

namespace App\ViewModels\Admin\Orders;

use App\Models\Admin\Order\AdminOrderDetail;
use App\ViewModels\Order\CartLineViewModel;

final class OrderDetailViewModel
{
    /**
     * @param CartLineViewModel[] $lines
     * @param OrderPaymentViewModel[] $payments
     */
    public function __construct(
        public readonly int $orderId,
        public readonly string $userName,
        public readonly string $userEmail,
        public readonly string $statusLabel,
        public readonly string $createdAtLabel,
        public readonly int $itemCount,
        public readonly string $totalAmountLabel,
        public readonly bool $canMarkPaid,
        public readonly string $markPaidAction,
        public readonly bool $canCancel,
        public readonly string $cancelAction,
        public readonly array $lines,
        public readonly array $payments,
        public readonly string $title = 'Order Detail - Haarlem Festival CMS',
        public readonly array $css = ['/css/admin/cms-dashboard.css', '/css/orders/orders.css'],
    ) {}

    // Maps the full admin order detail into the detail-page viewmodel. //
    public static function fromDetail(AdminOrderDetail $detail): self
    {
        return new self(
            orderId: $detail->summary->orderId,
            userName: $detail->summary->userName,
            userEmail: $detail->summary->userEmail,
            statusLabel: strtoupper($detail->summary->status),
            createdAtLabel: (new \DateTimeImmutable($detail->summary->createdAt))->format('d M Y H:i'),
            itemCount: $detail->summary->itemCount,
            totalAmountLabel: 'EUR ' . number_format($detail->summary->totalAmount, 2),
            canMarkPaid: $detail->summary->status === 'pending',
            markPaidAction: '/admin/orders/' . $detail->summary->orderId . '/mark-paid',
            canCancel: !in_array($detail->summary->status, ['cancelled'], true),
            cancelAction: '/admin/orders/' . $detail->summary->orderId . '/cancel',
            lines: array_map(
                static fn($line): CartLineViewModel => CartLineViewModel::fromLine($line),
                $detail->lines
            ),
            payments: array_map(
                static fn($payment): OrderPaymentViewModel => OrderPaymentViewModel::fromPayment($payment),
                $detail->payments
            ),
        );
    }
}
