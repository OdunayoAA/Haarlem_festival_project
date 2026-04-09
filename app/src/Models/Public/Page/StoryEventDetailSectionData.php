<?php

namespace App\Models\Public\Page;

use App\Models\Database\Event\Event;
use App\Models\Database\Content\Image;
use App\Models\Database\Event\SessionWithLocation;
use App\Models\Database\Commerce\TicketPrice;

final class StoryEventDetailSectionData
{
    /**
     * @param SessionWithLocation[] $sessions
     * @param TicketPrice[] $prices
     * @param Image[] $images
     */
    public function __construct(
        public readonly Event $event,
        public readonly array $sessions,
        public readonly array $prices,
        public readonly array $images,
    ) {}
}
