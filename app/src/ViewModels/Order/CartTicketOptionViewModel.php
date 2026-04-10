<?php

namespace App\ViewModels\Order;

use App\Models\Commerce\Order\OrderCatalogTicketOption;

final class CartTicketOptionViewModel
{
    public function __construct(
        public readonly string $value,
        public readonly string $label,
        public readonly string $priceLabel,
    ) {}

    // Maps one ticket option into the cart selection dropdown viewmodel. //
    public static function fromOption(OrderCatalogTicketOption $option): self
    {
        return new self(
            value: (string) $option->ticketPriceId,
            label: $option->label,
            priceLabel: $option->price <= 0.0 ? 'Pay as you like' : 'EUR ' . number_format($option->price, 2),
        );
    }
}
