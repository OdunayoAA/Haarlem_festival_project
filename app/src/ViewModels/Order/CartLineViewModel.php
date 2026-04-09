<?php

namespace App\ViewModels\Order;

use App\Models\Commerce\Order\OrderLine;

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
        public readonly ?string $availabilityLabel = null,
        public readonly bool $isReservation = false,
        public readonly int $adults = 0,
        public readonly int $children = 0,
        public readonly ?string $dietary = null,
    ) {}

    /**
     * Maps one readable order line into the cart line viewmodel.
     */
    public static function fromLine(OrderLine $line): self
    {
        $eventHref = $line->type->value === 'festival_pass'
            ? '/' . strtolower($line->eventType)
            : '/' . strtolower($line->eventType) . '/' . $line->eventSlug;

        $availabilityLabel = null;
        if ($line->availableSeats !== null) {
            $availabilityLabel = $line->totalSeats !== null
                ? sprintf('%d/%d', $line->availableSeats, $line->totalSeats)
                : sprintf('%d', $line->availableSeats);
        }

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
            availabilityLabel: $availabilityLabel,
            isReservation: $line->isReservation,
            adults: $line->adults,
            children: $line->children,
            dietary: $line->dietary,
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
