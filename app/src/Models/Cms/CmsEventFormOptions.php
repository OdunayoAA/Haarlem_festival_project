<?php

namespace App\Models\Cms;

use App\Models\Artist;
use App\Models\EventType;
use App\Models\Hall;
use App\Models\Location;
use App\Models\TicketType;

final class CmsEventFormOptions
{
    /**
     * @param EventType[] $eventTypes
     * @param CmsEventTypeTemplate[] $templates
     * @param Location[] $locations
     * @param Hall[] $halls
     * @param TicketType[] $ticketTypes
     * @param Artist[] $danceArtists
     */
    public function __construct(
        public readonly array $eventTypes,
        public readonly array $templates,
        public readonly array $locations,
        public readonly array $halls,
        public readonly array $ticketTypes,
        public readonly array $danceArtists,
    ) {}
}
