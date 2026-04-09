<?php

namespace App\Models\Admin\History;

final class HistoryLandingTicketsInput
{
    public function __construct(
        public readonly string $heading,
        public readonly string $intro,
        public readonly HistoryTicketCardInput $regularTicket,
        public readonly HistoryTicketCardInput $familyTicket,
        public readonly string $daysText,
        public readonly string $timesText,
        public readonly string $languagesText,
        public readonly int $maxSpots,
        public readonly int $eventId,
    ) {}
}
