<?php

namespace App\Models\Commerce\Order;

final class OrderCatalogPassOption
{
    public function __construct(
        public readonly int $festivalPassId,
        public readonly string $title,
        public readonly string $subtitle,
        public readonly float $price,
        public readonly bool $selected = false,
    ) {}
}
