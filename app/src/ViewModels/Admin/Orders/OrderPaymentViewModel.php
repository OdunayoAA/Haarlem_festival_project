<?php

namespace App\ViewModels\Admin\Orders;

use App\Models\Database\Commerce\Payment;

final class OrderPaymentViewModel
{
    public function __construct(
        public readonly string $method,
        public readonly string $statusLabel,
        public readonly string $amountLabel,
        public readonly string $createdAtLabel,
    ) {}

    /**
     * Maps one payment attempt into the admin order detail payment row.
     */
    public static function fromPayment(Payment $payment): self
    {
        return new self(
            method: (string) ($payment->paymentMethod ?? 'Unknown'),
            statusLabel: strtoupper($payment->status),
            amountLabel: 'EUR ' . number_format($payment->amount, 2),
            createdAtLabel: $payment->createdAt !== null
                ? (new \DateTimeImmutable($payment->createdAt))->format('d M Y H:i')
                : '',
        );
    }
}