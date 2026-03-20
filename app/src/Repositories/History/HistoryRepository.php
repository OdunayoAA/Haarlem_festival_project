<?php

namespace App\Repositories\History;

use App\Framework\BaseRepository;

class HistoryRepository extends BaseRepository implements IHistoryRepository
{
    public static function createDefault(): self
    {
        return new self();
    }

    /**
     * All 9 tour location cards for the landing page
     * Joins events + locations + images (card_image)
     */
    public function getTourLocations(): array
    {
        return $this->fetchAll("
            SELECT
                e.id          AS event_id,
                e.title,
                e.slug,
                e.description AS subtitle,
                l.name        AS location_name,
                l.address,
                l.id          AS location_id,
                l.lat,
                l.lng,
                i.file_name   AS card_image
            FROM events e
            JOIN locations l
                ON l.name = e.title
            LEFT JOIN images i
                ON i.event_id    = e.id
                AND i.image_type = 'card_image'
            WHERE e.event_type_id = 5
            ORDER BY e.id ASC
        ");
    }

    /**
     * Regular and Family ticket types with prices
     * Pulls distinct prices from ticket_prices
     * via sessions linked to Church of St. Bavo (event slug)
     */
    public function getTicketTypes(): array
    {
        return $this->fetchAll("
            SELECT DISTINCT
                tt.id,
                tt.name,
                tp.price,
                tt.is_all_access
            FROM ticket_types tt
            JOIN ticket_prices tp
                ON tp.ticket_type_id = tt.id
            JOIN sessions s
                ON s.id = tp.session_id
            JOIN events e
                ON e.id = s.event_id
            WHERE e.slug   = 'church-of-st-bavo'
            AND   tt.name IN ('Regular', 'Family')
            ORDER BY tt.id ASC
        ");
    }

    /**
     * Available tour days, times and languages
     * Pulled from sessions for the history tour
     * Referenced by event slug — no hardcoded IDs
     */
    public function getTourSessions(): array
    {
        return $this->fetchAll("
            SELECT DISTINCT
                DAYNAME(s.session_date)              AS day_name,
                s.session_date,
                TIME_FORMAT(s.start_time, '%H:%i')   AS start_time,
                s.language,
                s.available_seats
            FROM sessions s
            JOIN events e ON e.id = s.event_id
            WHERE e.slug = 'church-of-st-bavo'
            ORDER BY s.session_date ASC, s.start_time ASC
        ");
    }

    /**
     * Available spots for a specific day + time + language combo
     * Used to update the modal's available spots counter
     */
    public function getAvailableSpots(string $date, string $time, string $language): int
    {
        $row = $this->fetchOne("
            SELECT s.available_seats
            FROM sessions s
            JOIN events e ON e.id = s.event_id
            WHERE e.slug       = 'church-of-st-bavo'
            AND s.session_date = ?
            AND s.start_time   = ?
            AND s.language     = ?
            LIMIT 1
        ", [$date, $time, $language]);

        return $row ? (int) $row['available_seats'] : 0;
    }

    /**
     * Single location row for detail page map + address
     * Joins locations to events by matching name
     */
    public function getLocationByEventId(int $eventId): ?array
    {
        return $this->fetchOne("
            SELECT
                l.id,
                l.name,
                l.address,
                l.city,
                l.lat,
                l.lng
            FROM locations l
            JOIN events e ON e.title = l.name
            WHERE e.id = ?
            LIMIT 1
        ", [$eventId]);
    }

    /**
     * All visible page_sections for a detail page
     * Ordered by sort_order
     */
    public function getDetailSections(int $pageId): array
    {
        return $this->fetchAll("
            SELECT
                section_type,
                title,
                content,
                image_url,
                subtitle,
                label_text,
                button_text,
                button_url,
                sort_order
            FROM page_sections
            WHERE page_id    = ?
            AND   is_visible = 1
            ORDER BY sort_order ASC
        ", [$pageId]);
    }
}