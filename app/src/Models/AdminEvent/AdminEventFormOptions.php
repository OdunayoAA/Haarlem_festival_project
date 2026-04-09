<?php

namespace App\Models\AdminEvent;

use App\Models\Artist;
use App\Models\Hall;
use App\Models\Location;
use App\Models\TicketType;

final class AdminEventFormOptions
{
    /**
     * @param Location[] $locations
     * @param Hall[] $halls
     * @param TicketType[] $ticketTypes
     * @param Artist[] $danceArtists
     */
    public function __construct(
        public readonly array $locations,
        public readonly array $halls,
        public readonly array $ticketTypes,
        public readonly array $danceArtists,
    ) {}
}
