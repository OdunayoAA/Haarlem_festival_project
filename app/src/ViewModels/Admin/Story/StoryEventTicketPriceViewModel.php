<?php

namespace App\ViewModels\Admin\Story;

final class StoryEventTicketPriceViewModel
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
