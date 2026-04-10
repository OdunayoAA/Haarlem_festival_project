<?php

namespace App\Repositories\Session;

use App\Framework\BaseRepository;
use App\Models\Database\Event\Session;

class SessionRepository extends BaseRepository implements ISessionRepository
{
    private const SELECT_FIELDS = '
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
    ';

    private function hydrateSessionFromRow(array $sessionRow): Session
    {
        return Session::fromRow($sessionRow);
    }

    public function findById(int $sessionId): ?Session
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM sessions
             WHERE id = ?
             LIMIT 1',
            [$sessionId]
        );

        return $row ? $this->hydrateSessionFromRow($row) : null;
    }

    /** @return Session[] */
    public function findByEventId(int $eventId): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM sessions
             WHERE event_id = ?
             ORDER BY session_date ASC, start_time ASC',
            [$eventId]
        );

        return array_map(
            fn(array $row): Session => $this->hydrateSessionFromRow($row),
            $rows
        );
    }

    /**
     * @param int[] $eventIds
     * @return Session[]
     */
    public function findByEventIds(array $eventIds): array
    {
        if ($eventIds === []) {
            return [];
        }

        $placeholders = $this->buildPlaceholders($eventIds);

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM sessions
             WHERE event_id IN (' . $placeholders . ')
             ORDER BY event_id ASC, session_date ASC, start_time ASC',
            $eventIds
        );

        return array_map(
            fn(array $row): Session => $this->hydrateSessionFromRow($row),
            $rows
        );
    }

    /**
     * @param int[] $eventIds
     * @return array<int, Session[]>
     */
    public function findByEventIdsGrouped(array $eventIds, int $limit = 3): array
    {
        if ($eventIds === []) {
            return [];
        }

        $placeholders = $this->buildPlaceholders($eventIds);

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM sessions
             WHERE event_id IN (' . $placeholders . ')
             ORDER BY event_id ASC, session_date ASC, start_time ASC',
            $eventIds
        );

        $sessionsByEventId = [];
        $counts = [];

        foreach ($rows as $row) {
            $session = $this->hydrateSessionFromRow($row);
            $eventId = $session->eventId;

            if (($counts[$eventId] ?? 0) >= $limit) {
                continue;
            }

            $sessionsByEventId[$eventId][] = $session;
            $counts[$eventId] = ($counts[$eventId] ?? 0) + 1;
        }

        return $sessionsByEventId;
    }

    /**
     * @param int[] $ids
     * @return array<int, Session>
     */
    // Loads several sessions by id so the CMS can validate and sync nested session rows. //
    public function findByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $placeholders = $this->buildPlaceholders($ids);
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM sessions
             WHERE id IN (' . $placeholders . ')',
            $ids
        );

        $sessions = [];

        foreach ($rows as $row) {
            $session = $this->hydrateSessionFromRow($row);
            $sessions[$session->id] = $session;
        }

        return $sessions;
    }

    public function create(Session $session): int
    {
        $this->exec(
            'INSERT INTO sessions (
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
             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $session->eventId,
                $session->locationId,
                $session->hallId,
                $session->chefId,
                $session->sessionDate,
                $session->startTime,
                $session->endTime,
                $session->language,
                $session->totalSeats,
                $session->availableSeats,
                $session->remarks,
            ]
        );

        return $this->insertId();
    }

    public function update(Session $session): bool
    {
        return $this->exec(
            'UPDATE sessions SET
                event_id = ?,
                location_id = ?,
                hall_id = ?,
                chef_id = ?,
                session_date = ?,
                start_time = ?,
                end_time = ?,
                language = ?,
                total_seats = ?,
                available_seats = ?,
                remarks = ?
             WHERE id = ?',
            [
                $session->eventId,
                $session->locationId,
                $session->hallId,
                $session->chefId,
                $session->sessionDate,
                $session->startTime,
                $session->endTime,
                $session->language,
                $session->totalSeats,
                $session->availableSeats,
                $session->remarks,
                $session->id,
            ]
        );
    }

    // Recalculates available seats from paid orders only. //
    public function reconcileAvailableSeats(int $sessionId): void
    {
        $this->exec(
            "UPDATE sessions
             SET available_seats = GREATEST(0, total_seats - (
                 SELECT COALESCE(SUM(oi.quantity), 0)
                 FROM order_items oi
                 JOIN orders o ON o.id = oi.order_id
                 WHERE oi.reservation_session = sessions.id
                   AND o.status = 'paid'
             ))
             WHERE id = ?",
            [$sessionId]
        );
    }

    public function delete(int $sessionId): bool
    {
        return $this->exec(
            'DELETE FROM sessions WHERE id = ?',
            [$sessionId]
        );
    }

    public function deleteByEventId(int $eventId): bool
    {
        return $this->exec(
            'DELETE FROM sessions WHERE event_id = ?',
            [$eventId]
        );
    }
}


