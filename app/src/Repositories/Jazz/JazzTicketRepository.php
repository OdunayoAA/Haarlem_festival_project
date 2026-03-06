<?php
namespace App\Repositories\Jazz;

use PDO;

final class JazzTicketRepository
{
    public function __construct(private PDO $db) {}

    public function findTicketRowsForSession(int $sessionId): array
    {
        $sql = "
            SELECT
                tp.id AS ticket_price_id,
                tt.name AS ticket_type,
                tp.price,
                tp.discount
            FROM ticket_prices tp
            JOIN ticket_types tt ON tt.id = tp.ticket_type_id
            WHERE tp.session_id = :sid
            ORDER BY tt.name
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['sid' => $sessionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findMinTicketPriceForSession(int $sessionId): ?float
    {
        $sql = "SELECT MIN(price) AS min_price FROM ticket_prices WHERE session_id = :sid";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['sid' => $sessionId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row || $row['min_price'] === null) return null;
        return (float)$row['min_price'];
    }

    public function findMinTicketPriceForEvent(int $eventId): ?float
    {
        $sql = "
            SELECT MIN(tp.price) AS min_price
            FROM sessions s
            JOIN ticket_prices tp ON tp.session_id = s.id
            WHERE s.event_id = :eid
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['eid' => $eventId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row || $row['min_price'] === null) return null;
        return (float)$row['min_price'];
    }
}