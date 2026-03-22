<?php

namespace App\ViewModels\Order;

use App\Models\Order\CheckoutOrder;

final class CheckoutPageViewModel
{
    /**
     * @param OrderSummaryLineViewModel[] $lines
     */
    public function __construct(
        public readonly string $title,
        public readonly array $css,
        public readonly string $customerName,
        public readonly string $customerEmail,
        public readonly string $customerPhone,
        public readonly string $customerAddress,
        public readonly array $lines,
        public readonly int $itemCount,
        public readonly string $totalAmountLabel,
        public readonly string $payLaterAction,
    ) {}

    /**
     * Maps the typed checkout summary into the checkout page viewmodel.
     */
    public static function fromCheckout(CheckoutOrder $checkout): self
    {
        return new self(
            title: 'Checkout',
            css: ['/css/styles.css'],
            customerName: $checkout->customerName,
            customerEmail: $checkout->customerEmail,
            customerPhone: $checkout->customerPhone,
            customerAddress: $checkout->customerAddress,
            lines: array_map(
                static fn($line): OrderSummaryLineViewModel => OrderSummaryLineViewModel::fromLine($line),
                $checkout->lines
            ),
            itemCount: $checkout->itemCount,
            totalAmountLabel: 'EUR ' . number_format($checkout->totalAmount, 2),
            payLaterAction: '/checkout/pay-later',
        );
    }
}