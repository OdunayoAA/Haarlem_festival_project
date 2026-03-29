<?php

namespace App\ViewModels\History;

use App\Models\PageSection;

final class HistoryTicketsViewModel
{
    /**
     * @param HistoryTicketCardViewModel[] $tickets
     * @param string[] $days
     * @param string[] $times
     * @param string[] $languages
     * @param array $ticketPriceLookup
     * @param array $dayDateMap
     */
    public function __construct(
        public readonly string $heading,
        public readonly string $intro,
        public readonly array  $tickets,
        public readonly array  $days,
        public readonly array  $times,
        public readonly array  $languages,
        public readonly int    $maxSpots,
        public readonly int    $eventId,
        public readonly string $basePath,
        public readonly array  $ticketPriceLookup,
        public readonly array  $dayDateMap,
        public readonly string $csrfToken,
    ) {}

    public static function fromSection(PageSection $section): self
    {
        $data = self::decodeContent($section->content);
        $basePath = '/assets/history/';
        $eventId = (int) ($data['event_id'] ?? 46);

        $tickets = array_map(
            fn(array $t): HistoryTicketCardViewModel => HistoryTicketCardViewModel::fromArray($t, $basePath),
            $data['tickets'] ?? []
        );

        // Load ticket prices from database for this event
        $ticketPriceLookup = self::loadTicketPriceLookup($eventId);
        $dayDateMap = self::loadDayDateMap($eventId);

        // Generate CSRF token
        $csrfToken = \App\Framework\Csrf::token();

        return new self(
            heading:            $section->title ?? 'Tickets & Pricing',
            intro:              $data['intro'] ?? '',
            tickets:            $tickets,
            days:               $data['days'] ?? array_values($dayDateMap),
            times:              $data['times'] ?? ['10:00', '13:00', '16:00'],
            languages:          $data['languages'] ?? ['English', 'Dutch'],
            maxSpots:           (int) ($data['max_spots'] ?? 12),
            eventId:            $eventId,
            basePath:           $basePath,
            ticketPriceLookup:  $ticketPriceLookup,
            dayDateMap:         $dayDateMap,
            csrfToken:          $csrfToken,
        );
    }

    /**
     * Loads ticket price IDs indexed by "date|time|language|ticketTypeId"
     */
    private static function loadTicketPriceLookup(int $eventId): array
    {
        $db = \App\Framework\Database::pdo();

        $stmt = $db->prepare(
            'SELECT tp.id as ticket_price_id, tp.ticket_type_id,
                    s.session_date, s.start_time, s.language
             FROM ticket_prices tp
             JOIN sessions s ON s.id = tp.session_id
             WHERE s.event_id = ?
             ORDER BY s.session_date, s.start_time, s.language'
        );
        $stmt->execute([$eventId]);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $lookup = [];
        foreach ($rows as $row) {
            $date = $row['session_date'];
            $time = substr($row['start_time'], 0, 5); // "10:00"
            $lang = $row['language'];
            $typeId = (int) $row['ticket_type_id'];
            $key = $date . '|' . $time . '|' . $lang . '|' . $typeId;
            $lookup[$key] = (int) $row['ticket_price_id'];
        }

        return $lookup;
    }

    /**
     * Loads day name to date mapping for this event's sessions
     */
    private static function loadDayDateMap(int $eventId): array
    {
        $db = \App\Framework\Database::pdo();

        $stmt = $db->prepare(
            'SELECT DISTINCT session_date, DAYNAME(session_date) as day_name
             FROM sessions
             WHERE event_id = ?
             ORDER BY session_date'
        );
        $stmt->execute([$eventId]);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $map = [];
        foreach ($rows as $row) {
            $map[$row['day_name']] = $row['session_date'];
        }

        return $map;
    }

    private static function decodeContent(?string $content): array
    {
        $text = trim((string) $content);
        if ($text === '' || !str_starts_with($text, '{')) {
            return [];
        }
        $decoded = json_decode($text, true);
        return is_array($decoded) ? $decoded : [];
    }
}