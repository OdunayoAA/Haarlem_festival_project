<?php

namespace App\Models\Page;

use App\Models\Event;
use App\Models\SessionWithLocation;

final class EventReservationSectionData
{
    /**
     * @param SessionWithLocation[] $sessions
     */
    public function __construct(
        public readonly Event $event,
        public readonly array $sessions,
    ) {}
}
