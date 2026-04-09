<?php

namespace App\Models\Public\Page;

use App\Models\Database\Event\Event;
use App\Models\Database\Content\Image;
use App\Models\Database\Content\Page;
use App\Models\Database\Event\SessionWithLocation;
use App\Models\Database\Commerce\TicketPrice;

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
