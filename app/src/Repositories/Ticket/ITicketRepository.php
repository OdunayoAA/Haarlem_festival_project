<?php

namespace App\Repositories\Ticket;

use App\Models\Database\Commerce\TicketPrice;

interface ITicketRepository
{
    public function findById(int $id): ?TicketPrice;

    /**
     * @return TicketPrice[]
     */
    public function findPricingByEventId(int $eventId): array;

    /**
     * @param int[] $ids
     * @return array<int, TicketPrice>
     */
    public function findByIds(array $ids): array;

    /**
     * @param int[] $sessionIds
     * @return array<int, TicketPrice[]>
     */
    public function findPricingBySessionIds(array $sessionIds): array;

    public function findReservationFeeBySessionId(int $sessionId): ?TicketPrice;

    /**
     * @param int[] $eventIds
     * @return array<int, float>
     */
    public function findMinPriceByEventIds(array $eventIds): array;

    /**
     * @param int[] $eventIds
     * @return array<int, array{min: float|null, max: float|null}>
     */
    public function findRegularPriceRangeByEventIds(array $eventIds): array;

    public function createPrice(TicketPrice $ticketPrice): int;

    public function updatePrice(TicketPrice $ticketPrice): bool;

    public function deletePrice(int $id): bool;

    public function deleteBySessionId(int $sessionId): bool;
}
