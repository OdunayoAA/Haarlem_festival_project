<?php

namespace App\ViewModels\Order;

use App\Models\Commerce\Order\PaymentCompletionResult;

final class PaymentSuccessPageViewModel
{
    public function __construct(
        public readonly string $title,
        public readonly array $css,
        public readonly int $orderId,
        public readonly string $orderMessage,
        public readonly int $ticketCount,
        public readonly string $ticketMessage,
        public readonly bool $emailSent,
        public readonly string $customerEmail,
        public readonly string $orderHref,
        public readonly string $programHref,
    ) {}

    public static function fromPaymentResult(PaymentCompletionResult $result, string $customerEmail): self
    {
        return new self(
            title: 'Payment Confirmed - Haarlem Festival',
            css: ['/css/orders/orders.css'],
            orderId: $result->orderId,
            orderMessage: 'Your order ' . $result->orderId . ' has been paid successfully.',
            ticketCount: $result->ticketCount,
            ticketMessage: self::ticketMessage($result->ticketCount),
            emailSent: $result->emailSent,
            customerEmail: $customerEmail,
            orderHref: '/orders/' . $result->orderId,
            programHref: '/program',
        );
    }

    private static function ticketMessage(int $ticketCount): string
    {
        if ($ticketCount <= 0) {
            return '';
        }

        return $ticketCount . ' ticket' . ($ticketCount === 1 ? '' : 's') . ' generated and ready to view.';
    }
}
