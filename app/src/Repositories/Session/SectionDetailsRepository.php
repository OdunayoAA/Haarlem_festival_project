<?php

namespace App\Repositories\Session;

use App\Framework\BaseRepository;
use App\Models\SessionWithLocation;
use App\Models\SessionWithLocationAndHall;

class SessionDetailsRepository extends BaseRepository implements ISessionDetailsRepository
{
    private function mapRowToSessionWithLocation(array $row): SessionWithLocation
    {
        return SessionWithLocation::fromRow($row);
    }

    private function mapRowToSessionWithLocationAndHall(array $row): SessionWithLocationAndHall
    {
        return SessionWithLocationAndHall::fromRow($row);
    }

    /**
     * @return SessionWithLocation[]
     */
    public function findByEventIdWithLocation(int $eventId): array
    {
        $rows = $this->fetchAll(
            'SELECT
                s.id,
                s.event_id,
                s.session_date,
                s.start_time,
                s.end_time,
                s.language,
                s.total_seats,
                s.available_seats,
                s.remarks,
                l.name AS location_name,
                l.address AS location_address,
                l.city AS location_city
             FROM sessions s
             JOIN locations l ON l.id = s.location_id
             WHERE s.event_id = ?
             ORDER BY s.session_date ASC, s.start_time ASC',
            [$eventId]
        );

        return array_map(
            fn(array $row): SessionWithLocation => $this->mapRowToSessionWithLocation($row),
            $rows
        );
    }

    /**
     * @return SessionWithLocationAndHall[]
     */
    public function findByEventIdWithLocationAndHall(int $eventId): array
    {
        $rows = $this->fetchAll(
            'SELECT
                s.id,
                s.event_id,
                s.session_date,
                s.start_time,
                s.end_time,
                s.language,
                s.total_seats,
                s.available_seats,
                s.remarks,
                l.name AS location_name,
                l.address AS location_address,
                l.city AS location_city,
                h.name AS hall_name,
                h.capacity AS hall_capacity
             FROM sessions s
             JOIN locations l ON l.id = s.location_id
             LEFT JOIN halls h ON h.id = s.hall_id
             WHERE s.event_id = ?
             ORDER BY s.session_date ASC, s.start_time ASC',
            [$eventId]
        );

        return array_map(
            fn(array $row): SessionWithLocationAndHall => $this->mapRowToSessionWithLocationAndHall($row),
            $rows
        );
    }
}