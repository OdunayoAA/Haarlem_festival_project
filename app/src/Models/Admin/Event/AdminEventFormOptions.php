<?php

namespace App\Models\Admin\Event;

use App\Models\Database\Artist\Artist;
use App\Models\Database\Venue\Hall;
use App\Models\Database\Venue\Location;
use App\Models\Database\Commerce\TicketType;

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
