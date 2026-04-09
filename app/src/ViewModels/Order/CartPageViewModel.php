<?php

namespace App\ViewModels\Order;

use App\Models\Commerce\Order\OrderCart;

final class CartPageViewModel
{
    /**
     * @param CartLineViewModel[] $lines
     */
    public function __construct(
        public readonly array $lines,
        public readonly ?CartCatalogViewModel $catalog,
        public readonly string $totalAmountLabel,
        public readonly int $itemCount,
        public readonly string $title = 'Cart - Haarlem Festival',
        public readonly string $css = '/css/style.css',
    ) {}

    /**
     * Maps the cart and optional event catalog into the cart page viewmodel.
     */
    public static function fromData(OrderCart $cart, ?CartCatalogViewModel $catalog): self
    {
        return new self(
            lines: array_map(
                static fn($line): CartLineViewModel => CartLineViewModel::fromLine($line),
                $cart->lines
            ),
            catalog: $catalog,
            totalAmountLabel: 'EUR ' . number_format($cart->totalAmount, 2),
            itemCount: $cart->itemCount,
        );
    }
}