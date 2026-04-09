<?php

namespace App\Models\Public\Page;

use App\Models\Database\Event\Event;
use App\Models\Database\Event\SessionWithLocation;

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
