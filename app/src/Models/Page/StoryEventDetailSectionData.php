<?php

namespace App\Models\Page;

use App\Models\Event;
use App\Models\Image;
use App\Models\SessionWithLocation;
use App\Models\TicketPrice;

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
