<?php

namespace App\Repositories\Session;

use App\Framework\BaseRepository;
use App\Models\Session;

class SessionRepository extends BaseRepository implements ISessionRepository
{
    public static function createDefault(): self
    {
        return new self();
    }

    /** @return Session[] */
    public function findByEventId(int $eventId): array
    {
        $rows = $this->fetchAll("
            SELECT
                id,
                event_id,
                location_id,
                hall_id,
                chef_id,
                session_date,
                start_time,
                end_time,
                language,
                total_seats,
                available_seats,
                remarks,
                created_at
            FROM sessions
            WHERE event_id = ?
            ORDER BY session_date ASC, start_time ASC
        ", [$eventId]);

        return array_map(fn($row) => Session::fromRow($row), $rows);
    }

    /**
     * Sessions joined with location, hall and min ticket price.
     * Returns enriched arrays — not Session models — because
     * the result merges columns from multiple tables.
     * @return array<int, mixed>
     */
    public function findDetailedByEventId(int $eventId): array
    {
        return $this->fetchAll("
            SELECT
                s.id,
                s.event_id,
                s.session_date,
                s.start_time,
                s.end_time,
                s.language,
                s.available_seats,
                s.total_seats,
                l.name        AS location_name,
                l.address,
                l.city,
                h.name        AS hall_name,
                MIN(tp.price) AS min_price
            FROM sessions s
            JOIN  locations l          ON l.id  = s.location_id
            LEFT JOIN halls h          ON h.id  = s.hall_id
            LEFT JOIN ticket_prices tp ON tp.session_id = s.id
            WHERE s.event_id = ?
            GROUP BY
                s.id, s.event_id, s.session_date, s.start_time, s.end_time,
                s.language, s.available_seats, s.total_seats,
                l.name, l.address, l.city, h.name
            ORDER BY s.session_date ASC, s.start_time ASC
        ", [$eventId]);
    }

   /**
 * @param  int[] $eventIds
 * @return array<int, array<int, mixed>>  keyed by event_id
 */
public function findGroupedByEventIds(array $eventIds, int $limit = 2): array
{
    if (empty($eventIds)) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($eventIds), '?'));

    $rows = $this->fetchAll("
        SELECT
            s.event_id,
            s.id,
            s.session_date,
            s.start_time,
            s.end_time,
            s.available_seats
        FROM sessions s
        WHERE s.event_id IN ($placeholders)
        ORDER BY s.session_date ASC, s.start_time ASC
    ", $eventIds);

    $grouped = [];

    foreach ($rows as $row) {
        $eventId = (int)$row['event_id'];

        if (!isset($grouped[$eventId])) {
            $grouped[$eventId] = [];
        }

        if (count($grouped[$eventId]) >= $limit) {
            continue;
        }

        $grouped[$eventId][] = [
            'id'              => (int)$row['id'],
            'session_date'    => $row['session_date'],
            'start_time'      => $row['start_time'],
            'end_time'        => $row['end_time'],
            'available_seats' => (int)$row['available_seats'],
        ];
    }

    return $grouped;
}
}