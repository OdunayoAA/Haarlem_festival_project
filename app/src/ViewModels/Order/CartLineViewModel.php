<?php

namespace App\ViewModels\Order;

use App\Models\Order\OrderLine;

final class CartLineViewModel
{
    public function __construct(
        public readonly int $orderItemId,
        public readonly string $eventTitle,
        public readonly string $eventHref,
        public readonly string $lineTitle,
        public readonly string $lineSubtitle,
        public readonly int $quantity,
        public readonly string $unitPriceLabel,
        public readonly string $lineTotalLabel,
        public readonly string $updateAction,
        public readonly string $removeAction,
        public readonly bool $isFestivalPass,
    ) {}

    /**
     * Maps one readable order line into the cart line viewmodel.
     */
    public static function fromLine(OrderLine $line): self
    {
        $eventHref = $line->type->value === 'festival_pass'
            ? '/' . strtolower($line->eventType)
            : '/' . strtolower($line->eventType) . '/' . $line->eventSlug;

        return new self(
            orderItemId: $line->orderItemId,
            eventTitle: $line->eventTitle,
            eventHref: $eventHref,
            lineTitle: $line->lineTitle,
            lineSubtitle: $line->lineSubtitle,
            quantity: $line->quantity,
            unitPriceLabel: self::formatMoney($line->unitPrice),
            lineTotalLabel: self::formatMoney($line->lineTotal),
            updateAction: '/cart/items/' . $line->orderItemId . '/update',
            removeAction: '/cart/items/' . $line->orderItemId . '/remove',
            isFestivalPass: $line->type->value === 'festival_pass',
        );
    }

    /**
     * Formats one numeric amount into the currency label shown in the cart.
     */
    private static function formatMoney(float $amount): string
    {
        return 'EUR ' . number_format($amount, 2);
    }
}