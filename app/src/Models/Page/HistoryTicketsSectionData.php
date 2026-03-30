<?php

namespace App\Models\Page;

final class HistoryTicketsSectionData
{
    /**
     * @param HistoryTicketCard[] $ticketCards
     * @param HistoryScheduleRow[] $sessions
     */
    public function __construct(
        public readonly int $eventId,
        public readonly array $ticketCards,
        public readonly array $sessions,
    ) {}
}
