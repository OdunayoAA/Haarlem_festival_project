<?php

namespace App\Models\Public\Page;

use App\Models\Database\Content\Image;
use App\Models\Database\Commerce\TicketPrice;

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
