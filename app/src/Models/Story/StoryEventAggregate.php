<?php

namespace App\Models\Story;

use App\Models\Event;
use App\Models\Image;
use App\Models\Page;
use App\Models\SessionWithLocation;
use App\Models\TicketPrice;

final class StoryEventAggregate
{
    /**
     * @param SessionWithLocation[] $sessions
     * @param TicketPrice[] $prices
     * @param Image[] $images
     */
    public function __construct(
        public Event $event,
        public ?Page $page,
        public array $sessions,
        public array $prices,
        public array $images,
    ) {}
}
