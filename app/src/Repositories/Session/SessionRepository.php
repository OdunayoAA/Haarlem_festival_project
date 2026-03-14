<?php

namespace App\Repositories\Session;

use App\Framework\BaseRepository;
use App\Repositories\Session\ISessionRepository;

class SessionRepository extends BaseRepository implements ISessionRepository
{
    /**
     * Sessions with location joined — used for sessions_timing section.
     * No need to call a separate LocationRepository.
     * @return array[]
     */
    public function findByEventIdWithLocation(int $eventId): array
    {
        return $this->fetchAll('
            SELECT
                s.id,
                s.event_id,
                s.session_date,
                s.start_time,
                s.end_time,
                s.language,
                s.total_seats,
                s.available_seats,
                s.remarks,
                l.name    AS location_name,
                l.address AS location_address,
                l.city    AS location_city
            FROM sessions s
            JOIN locations l ON l.id = s.location_id
            WHERE s.event_id = ?
            ORDER BY s.session_date ASC, s.start_time ASC
        ', [$eventId]);
    }

    /**
     * Sessions with location + hall — used for Jazz (Patronaat has named halls).
     * @return array[]
     */
    public function findByEventIdWithLocationAndHall(int $eventId): array
    {
        return $this->fetchAll('
            SELECT
                s.id,
                s.event_id,
                s.session_date,
                s.start_time,
                s.end_time,
                s.language,
                s.total_seats,
                s.available_seats,
                s.remarks,
                l.name     AS location_name,
                l.address  AS location_address,
                l.city     AS location_city,
                h.name     AS hall_name,
                h.capacity AS hall_capacity
            FROM sessions s
            JOIN locations l   ON l.id = s.location_id
            LEFT JOIN halls h  ON h.id = s.hall_id
            WHERE s.event_id = ?
            ORDER BY s.session_date ASC, s.start_time ASC
        ', [$eventId]);
    }

    /**
     * Sessions for multiple events in ONE query — used for card lists.
     * Returns array keyed by event_id, capped at $limit per event.
     *
     * @param  int[]           $eventIds
     * @return array<int, array[]>
     */
    public function findGroupedByEventIds(array $eventIds, int $limit = 3): array
    {
        if (empty($eventIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($eventIds), '?'));

        $rows = $this->fetchAll("
            SELECT
                s.id,
                s.event_id,
                s.session_date,
                s.start_time,
                s.end_time,
                s.available_seats,
                s.total_seats,
                l.name AS location_name,
                l.city AS location_city
            FROM sessions s
            JOIN locations l ON l.id = s.location_id
            WHERE s.event_id IN ($placeholders)
            ORDER BY s.event_id ASC, s.session_date ASC, s.start_time ASC
        ", $eventIds);

        $grouped = [];
        $counts  = [];
        foreach ($rows as $row) {
            $eid = (int) $row['event_id'];
            if (($counts[$eid] ?? 0) < $limit) {
                $grouped[$eid][] = $row;
                $counts[$eid]    = ($counts[$eid] ?? 0) + 1;
            }
        }

        return $grouped;
    }

    public function create(array $data): int
    {
        $this->exec('
            INSERT INTO sessions (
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
                remarks
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ', [
            $data['event_id'],
            $data['location_id'],
            $data['hall_id']         ?? null,
            $data['chef_id']         ?? null,
            $data['session_date'],
            $data['start_time'],
            $data['end_time'],
            $data['language']        ?? null,
            $data['total_seats'],
            $data['available_seats'],
            $data['remarks']         ?? null,
        ]);

        return (int) $this->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->exec('
            UPDATE sessions SET
                location_id     = ?,
                hall_id         = ?,
                chef_id         = ?,
                session_date    = ?,
                start_time      = ?,
                end_time        = ?,
                language        = ?,
                total_seats     = ?,
                available_seats = ?,
                remarks         = ?
            WHERE id = ?
        ', [
            $data['location_id'],
            $data['hall_id']         ?? null,
            $data['chef_id']         ?? null,
            $data['session_date'],
            $data['start_time'],
            $data['end_time'],
            $data['language']        ?? null,
            $data['total_seats'],
            $data['available_seats'],
            $data['remarks']         ?? null,
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $this->exec('DELETE FROM sessions WHERE id = ?', [$id]);
    }

    public function deleteByEventId(int $eventId): void
    {
        $this->exec('DELETE FROM sessions WHERE event_id = ?', [$eventId]);
    }
}
