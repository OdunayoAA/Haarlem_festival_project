<?php

namespace App\Models\Admin\Story;

use App\Models\Database\Commerce\TicketType;
use App\Models\Database\Venue\Location;

final class StoryEventFormOptions
{
    /**
     * @param Location[] $locations
     * @param TicketType[] $ticketTypes
     */
    public function __construct(
        public readonly array $locations,
        public readonly array $ticketTypes,
    ) {}
}
