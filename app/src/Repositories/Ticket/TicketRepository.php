<?php

namespace App\Repositories\Ticket;

use App\Framework\BaseRepository;

final class TicketRepository extends BaseRepository implements ITicketRepository
{
    public static function createDefault(): self
    {
        return new self();
    }

    /**
     * Find all pricing rows for one event, grouped by ticket type name.
     * Each item: ['ticket_type' => string, 'price' => float, 'discount' => float]
     */
    public function findPricingByEventId(int $eventId): array
    {
        if ($eventId <= 0) {
            return [];
        }

        $rows = $this->fetchAll("
            SELECT DISTINCT tt.name AS ticket_type, tp.price, tp.discount
            FROM ticket_prices tp
            JOIN ticket_types tt ON tt.id = tp.ticket_type_id
            JOIN sessions s      ON s.id  = tp.session_id
            WHERE s.event_id = ?
            ORDER BY tp.price ASC
        ", [$eventId]);

        return array_map(static fn($row) => [
            'ticket_type' => (string)($row['ticket_type'] ?? ''),
            'price'       => (float)($row['price'] ?? 0),
            'discount'    => (float)($row['discount'] ?? 0),
        ], $rows);
    }

    /**
     * @param  int[] $eventIds
     * @return array<int, float>
     */
    public function findMinPriceByEventIds(array $eventIds): array
    {
        if (empty($eventIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($eventIds), '?'));

        $rows = $this->fetchAll("
            SELECT
                s.event_id,
                MIN(tp.price) AS min_price
            FROM ticket_prices tp
            JOIN sessions s ON s.id = tp.session_id
            WHERE s.event_id IN ($placeholders)
            GROUP BY s.event_id
        ", $eventIds);

        $result = [];

        foreach ($rows as $row) {
            $result[(int)$row['event_id']] = (float)$row['min_price'];
        }

        return $result;
    }

    /**
     * Regular tickets (ticket_type_id = 1) price range per event.
     * @param int[] $eventIds
     * @return array<int, array{min: float|null, max: float|null}>
     */
    public function findRegularPriceRangeByEventIds(array $eventIds): array
    {
        if (empty($eventIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($eventIds), '?'));

        $rows = $this->fetchAll("
            SELECT s.event_id, MIN(tp.price) AS min_price, MAX(tp.price) AS max_price
            FROM ticket_prices tp
            JOIN sessions s ON s.id = tp.session_id
            WHERE s.event_id IN ($placeholders) AND tp.ticket_type_id = 1
            GROUP BY s.event_id
        ", $eventIds);

        $result = [];
        foreach ($rows as $row) {
            $result[(int)$row['event_id']] = [
                'min' => isset($row['min_price']) ? (float)$row['min_price'] : null,
                'max' => isset($row['max_price']) ? (float)$row['max_price'] : null,
            ];
        }

        return $result;
    }

}
