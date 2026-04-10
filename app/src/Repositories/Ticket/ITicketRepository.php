<?php

namespace App\Repositories\Ticket;

use App\Models\Database\Commerce\TicketPrice;

interface ITicketRepository
{
    public function findTicketPriceById(int $ticketPriceId): ?TicketPrice;

    /** @return TicketPrice[] */
    public function findTicketPricesByEventId(int $eventId): array;

    /**
     * @param int[] $ids
     * @return array<int, TicketPrice>
     */
    public function findTicketPricesByIds(array $ids): array;

    /**
     * @param int[] $sessionIds
     * @return array<int, TicketPrice[]>
     */
    public function findTicketPricesBySessionIds(array $sessionIds): array;

    public function findReservationFeeBySessionId(int $sessionId): ?TicketPrice;

    /**
     * @param int[] $eventIds
     * @return array<int, float>
     */
    public function findMinimumTicketPriceByEventIds(array $eventIds): array;

    /**
     * @param int[] $eventIds
     * @return array<int, array{min: float|null, max: float|null}>
     */
    public function findRegularTicketPriceRangesByEventIds(array $eventIds): array;

    public function createPrice(TicketPrice $ticketPrice): int;

    public function updatePrice(TicketPrice $ticketPrice): bool;

    public function deletePrice(int $ticketPriceId): bool;

    public function deleteBySessionId(int $sessionId): bool;
}

