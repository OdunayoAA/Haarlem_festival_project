<?php
namespace App\Repositories\Jazz;

use PDO;

final class JazzSessionRepository
{
    public function __construct(private PDO $db) {}

    public function findSessionsForEventWithVenue(int $eventId): array
    {
        $sql = "
            SELECT
                s.*,
                l.name AS location_name,
                l.address AS location_address,
                l.city AS location_city,
                h.name AS hall_name
            FROM sessions s
            JOIN locations l ON l.id = s.location_id
            LEFT JOIN halls h ON h.id = s.hall_id
            WHERE s.event_id = :event_id
            ORDER BY s.session_date, s.start_time
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['event_id' => $eventId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findNextSessionForEvent(int $eventId): ?array
    {
        // If you want "upcoming", compare to CURDATE(). For now, just earliest session.
        $sql = "
            SELECT s.*
            FROM sessions s
            WHERE s.event_id = :event_id
            ORDER BY s.session_date ASC, s.start_time ASC
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['event_id' => $eventId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findSessionHeader(int $sessionId): ?array
    {
        $sql = "
            SELECT
                s.id AS session_id,
                s.session_date,
                s.start_time,
                s.end_time,
                s.available_seats,
                e.title AS event_title,
                l.name AS location_name,
                COALESCE(h.name, '') AS hall_name
            FROM sessions s
            JOIN events e ON e.id = s.event_id
            JOIN locations l ON l.id = s.location_id
            LEFT JOIN halls h ON h.id = s.hall_id
            WHERE s.id = :sid
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['sid' => $sessionId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}