<?php

namespace App\ViewModels\Order;

use App\Models\Commerce\Order\OrderCatalogPassOption;

final class CartPassOptionViewModel
{
    public function __construct(
        public readonly string $value,
        public readonly string $title,
        public readonly string $subtitle,
        public readonly string $priceLabel,
    ) {}

    /**
     * Maps one festival-pass option into the cart selection viewmodel.
     */
    public static function fromOption(OrderCatalogPassOption $option): self
    {
        return new self(
            value: (string) $option->festivalPassId,
            title: $option->title,
            subtitle: $option->subtitle,
            priceLabel: 'EUR ' . number_format($option->price, 2),
        );
    }
}