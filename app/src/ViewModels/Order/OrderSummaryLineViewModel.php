<?php

namespace App\ViewModels\Order;

use App\Models\Commerce\Order\OrderLine;

final class OrderSummaryLineViewModel
{
    public function __construct(
        public readonly string $eventTitle,
        public readonly string $eventHref,
        public readonly string $lineTitle,
        public readonly string $lineSubtitle,
        public readonly int $quantity,
        public readonly string $unitPriceLabel,
        public readonly string $lineTotalLabel,
        public readonly bool $isFestivalPass,
    ) {}

    /**
     * Maps one readable order line into the shared summary line viewmodel.
     */
    public static function fromLine(OrderLine $line): self
    {
        $eventHref = $line->type->value === 'festival_pass'
            ? '/' . strtolower($line->eventType)
            : '/' . strtolower($line->eventType) . '/' . $line->eventSlug;

        return new self(
            eventTitle: $line->eventTitle,
            eventHref: $eventHref,
            lineTitle: $line->lineTitle,
            lineSubtitle: $line->lineSubtitle,
            quantity: $line->quantity,
            unitPriceLabel: self::formatMoney($line->unitPrice),
            lineTotalLabel: self::formatMoney($line->lineTotal),
            isFestivalPass: $line->type->value === 'festival_pass',
        );
    }

    /**
     * Formats one numeric amount for the shared order summary views.
     */
    private static function formatMoney(float $amount): string
    {
        return 'EUR ' . number_format($amount, 2);
    }
}