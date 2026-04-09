<?php

namespace App\Models\Public\Page;

/**
 * Runtime data attached to the History tickets section so the public view can render the Figma cards and resolve cart IDs without a round-trip.
 */
final class HistoryTicketsSectionData
{
    /**
     * @param HistoryTicketCard[]    $ticketCards
     * @param HistoryScheduleRow[]   $sessions
     * @param string[]               $days
     * @param string[]               $times
     * @param string[]               $languages
     * @param array<string, int>     $ticketPriceLookup
     * @param array<string, string>  $dayDateMap
     */
    public function __construct(
        public readonly int    $eventId,
        public readonly string $intro,
        public readonly array  $ticketCards,
        public readonly array  $sessions,
        public readonly array  $days,
        public readonly array  $times,
        public readonly array  $languages,
        public readonly int    $maxSpots,
        public readonly array  $ticketPriceLookup,
        public readonly array  $dayDateMap,
    ) {}
}
