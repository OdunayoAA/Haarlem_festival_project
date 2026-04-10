<?php

namespace App\Repositories\Ticket;

use App\Framework\BaseRepository;
use App\Models\Database\Commerce\TicketPrice;

class TicketRepository extends BaseRepository implements ITicketRepository
{
    private const SELECT_FIELDS = '
        tp.id,
        tp.session_id,
        tp.ticket_type_id,
        tp.price,
        tp.discount,
        tt.name AS ticket_type
    ';

    private function hydrateTicketPriceFromRow(array $row): TicketPrice
    {
        return TicketPrice::fromRow($row);
    }

    // Loads one ticket price by id. //
    public function findTicketPriceById(int $ticketPriceId): ?TicketPrice
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM ticket_prices tp
             JOIN ticket_types tt ON tt.id = tp.ticket_type_id
             WHERE tp.id = ?
             LIMIT 1',
            [$ticketPriceId]
        );

        return $row ? $this->hydrateTicketPriceFromRow($row) : null;
    }

    /** @return TicketPrice[] */
    public function findTicketPricesByEventId(int $eventId): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM ticket_prices tp
             JOIN ticket_types tt ON tt.id = tp.ticket_type_id
             JOIN sessions s ON s.id = tp.session_id
             WHERE s.event_id = ?
             ORDER BY tp.price ASC',
            [$eventId]
        );

        return array_map(
            fn(array $row): TicketPrice => $this->hydrateTicketPriceFromRow($row),
            $rows
        );
    }

    /**
     * @param int[] $ids
     * @return array<int, TicketPrice>
     */
    // Loads several ticket-price rows by id for cart, checkout, and admin detail flows. //
    public function findTicketPricesByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM ticket_prices tp
             JOIN ticket_types tt ON tt.id = tp.ticket_type_id
             WHERE tp.id IN (' . $this->buildPlaceholders($ids) . ')',
            $ids
        );

        $ticketPrices = [];

        foreach ($rows as $row) {
            $ticketPrice = $this->hydrateTicketPriceFromRow($row);
            $ticketPrices[$ticketPrice->id] = $ticketPrice;
        }

        return $ticketPrices;
    }

    /**
     * @param int[] $sessionIds
     * @return array<int, TicketPrice[]>
     */
    // Loads ticket prices grouped by session so the CMS can map nested pricing rows efficiently. //
    public function findTicketPricesBySessionIds(array $sessionIds): array
    {
        if ($sessionIds === []) {
            return [];
        }

        $placeholders = $this->buildPlaceholders($sessionIds);
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM ticket_prices tp
             JOIN ticket_types tt ON tt.id = tp.ticket_type_id
             WHERE tp.session_id IN (' . $placeholders . ')
             ORDER BY tp.session_id ASC, tt.is_all_access ASC, tt.name ASC',
            $sessionIds
        );

        $ticketPricesBySessionId = [];

        foreach ($rows as $row) {
            $ticketPrice = $this->hydrateTicketPriceFromRow($row);
            $ticketPricesBySessionId[$ticketPrice->sessionId][] = $ticketPrice;
        }

        return $ticketPricesBySessionId;
    }

    public function findReservationFeeBySessionId(int $sessionId): ?TicketPrice
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM ticket_prices tp
             JOIN ticket_types tt ON tt.id = tp.ticket_type_id
             WHERE tp.session_id = ? AND LOWER(tt.name) LIKE ?
             LIMIT 1',
            [$sessionId, 'reservation%']
        );

        return $row ? $this->hydrateTicketPriceFromRow($row) : null;
    }

    /**
     * @param int[] $eventIds
     * @return array<int, float>
     */
    public function findMinimumTicketPriceByEventIds(array $eventIds): array
    {
        if ($eventIds === []) {
            return [];
        }

        $placeholders = $this->buildPlaceholders($eventIds);

        $rows = $this->fetchAll(
            'SELECT
                s.event_id,
                MIN(tp.price - tp.discount) AS min_price
             FROM ticket_prices tp
             JOIN sessions s ON s.id = tp.session_id
             WHERE s.event_id IN (' . $placeholders . ')
             GROUP BY s.event_id',
            $eventIds
        );

        $result = [];

        foreach ($rows as $row) {
            $result[(int) $row['event_id']] = (float) $row['min_price'];
        }

        return $result;
    }

    /**
     * @param int[] $eventIds
     * @return array<int, array{min: float|null, max: float|null}>
     */
    public function findRegularTicketPriceRangesByEventIds(array $eventIds): array
    {
        if ($eventIds === []) {
            return [];
        }

        $placeholders = $this->buildPlaceholders($eventIds);

        $rows = $this->fetchAll(
            'SELECT
                s.event_id,
                MIN(tp.price - tp.discount) AS min_price,
                MAX(tp.price - tp.discount) AS max_price
             FROM ticket_prices tp
             JOIN sessions s ON s.id = tp.session_id
             WHERE s.event_id IN (' . $placeholders . ')
               AND tp.ticket_type_id = 1
             GROUP BY s.event_id',
            $eventIds
        );

        $result = [];

        foreach ($rows as $row) {
            $result[(int) $row['event_id']] = [
                'min' => $row['min_price'] !== null ? (float) $row['min_price'] : null,
                'max' => $row['max_price'] !== null ? (float) $row['max_price'] : null,
            ];
        }

        return $result;
    }

    public function createPrice(TicketPrice $ticketPrice): int
    {
        $this->exec(
            'INSERT INTO ticket_prices (session_id, ticket_type_id, price, discount)
             VALUES (?, ?, ?, ?)',
            [
                $ticketPrice->sessionId,
                $ticketPrice->ticketTypeId,
                $ticketPrice->price,
                $ticketPrice->discount,
            ]
        );

        return $this->insertId();
    }

    public function updatePrice(TicketPrice $ticketPrice): bool
    {
        return $this->exec(
            'UPDATE ticket_prices
             SET session_id = ?, ticket_type_id = ?, price = ?, discount = ?
             WHERE id = ?',
            [
                $ticketPrice->sessionId,
                $ticketPrice->ticketTypeId,
                $ticketPrice->price,
                $ticketPrice->discount,
                $ticketPrice->id,
            ]
        );
    }

    // Deletes one ticket-price row when the CMS removes an unsold price from a session. //
    public function deletePrice(int $ticketPriceId): bool
    {
        return $this->exec(
            'DELETE FROM ticket_prices WHERE id = ?',
            [$ticketPriceId]
        );
    }

    public function deleteBySessionId(int $sessionId): bool
    {
        return $this->exec(
            'DELETE FROM ticket_prices WHERE session_id = ?',
            [$sessionId]
        );
    }
}

