<?php

namespace App\Models\Page;

use App\Models\Image;
use App\Models\TicketPrice;

final class EventPricingSectionData
{
    /**
     * @param TicketPrice[] $prices
     * @param Image[] $images
     */
    public function __construct(
        public readonly array $prices,
        public readonly array $images,
    ) {}
}
