<?php

namespace App\Repositories\Ticket;

use App\Framework\BaseRepository;
use App\Repositories\Ticket\ITicketRepository;

class TicketRepository extends BaseRepository implements ITicketRepository
{
    /**
     * All ticket types + prices for one event — ONE query.
     * Used for the pricing section on any event detail page.
     * @return array[]
     */
    public function findPricingByEventId(int $eventId): array
    {
        return $this->fetchAll('
            SELECT DISTINCT
                tt.name  AS ticket_type,
                tp.price,
                tp.discount
            FROM ticket_prices tp
            JOIN ticket_types tt ON tt.id = tp.ticket_type_id
            JOIN sessions s      ON s.id  = tp.session_id
            WHERE s.event_id = ?
            ORDER BY tp.price ASC
        ', [$eventId]);
    }

    /**
     * Min price per event for multiple events — ONE query.
     * Used for card lists to show "from €X".
     *
     * @param  int[]             $eventIds
     * @return array<int, float> keyed by event_id
     */
    public function findMinPriceByEventIds(array $eventIds): array
    {
        if (empty($eventIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($eventIds), '?'));

        $rows = $this->fetchAll("
            SELECT s.event_id, MIN(tp.price) AS min_price
            FROM ticket_prices tp
            JOIN sessions s ON s.id = tp.session_id
            WHERE s.event_id IN ($placeholders)
            GROUP BY s.event_id
        ", $eventIds);

        $result = [];
        foreach ($rows as $row) {
            $result[(int) $row['event_id']] = (float) $row['min_price'];
        }

        return $result;
    }

    /**
     * Regular ticket (ticket_type_id = 1) price range per event — ONE query.
     * Used for the Yummy restaurant card price range display.
     *
     * @param  int[] $eventIds
     * @return array<int, array{min: float|null, max: float|null}>
     */
    public function findRegularPriceRangeByEventIds(array $eventIds): array
    {
        if (empty($eventIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($eventIds), '?'));

        $rows = $this->fetchAll("
            SELECT
                s.event_id,
                MIN(tp.price) AS min_price,
                MAX(tp.price) AS max_price
            FROM ticket_prices tp
            JOIN sessions s ON s.id = tp.session_id
            WHERE s.event_id     IN ($placeholders)
              AND tp.ticket_type_id = 1
            GROUP BY s.event_id
        ", $eventIds);

        $result = [];
        foreach ($rows as $row) {
            $result[(int) $row['event_id']] = [
                'min' => $row['min_price'] !== null ? (float) $row['min_price'] : null,
                'max' => $row['max_price'] !== null ? (float) $row['max_price'] : null,
            ];
        }

        return $result;
    }

    public function createPrice(array $data): int
    {
        $this->exec('
            INSERT INTO ticket_prices (session_id, ticket_type_id, price, discount)
            VALUES (?, ?, ?, ?)
        ', [
            $data['session_id'],
            $data['ticket_type_id'],
            $data['price'],
            $data['discount'] ?? 0.00,
        ]);

        return (int) $this->lastInsertId();
    }

    public function updatePrice(int $id, array $data): void
    {
        $this->exec('
            UPDATE ticket_prices SET price = ?, discount = ? WHERE id = ?
        ', [$data['price'], $data['discount'] ?? 0.00, $id]);
    }

    public function deleteBySessionId(int $sessionId): void
    {
        $this->exec('DELETE FROM ticket_prices WHERE session_id = ?', [$sessionId]);
    }
}
