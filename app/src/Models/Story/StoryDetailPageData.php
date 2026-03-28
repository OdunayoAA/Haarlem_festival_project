<?php

namespace App\Models\Story;

use App\Models\Event;
use App\Models\Image;
use App\Models\Page;
use App\Models\SessionWithLocation;
use App\Models\TicketPrice;

final class StoryDetailPageData
{
    /**
     * @param SessionWithLocation[] $sessions
     * @param TicketPrice[] $prices
     * @param Image[] $images
     */
    public function __construct(
        public readonly Event $event,
        public readonly Page $page,
        public readonly array $sessions,
        public readonly array $prices,
        public readonly array $images,
    ) {}
}

