<?php

namespace App\ViewModels\Admin\Events;

final class EventTicketPriceViewModel
{
    public function __construct(
        public readonly string $ticketTypeId,
        public readonly string $ticketTypeLabel,
        public readonly string $price,
        public readonly string $discount,
        public readonly string $priceError,
        public readonly string $discountError,
    ) {}
}
