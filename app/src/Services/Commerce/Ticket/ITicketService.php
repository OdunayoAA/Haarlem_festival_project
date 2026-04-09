<?php

namespace App\Services\Commerce\Ticket;

use App\Models\Database\Commerce\TicketPrice;

interface ITicketService
{
    /**
     * @return TicketPrice[]
     */
    public function findPricingByEventId(int $eventId): array;

    /**
     * @param int[] $sessionIds
     * @return array<int, TicketPrice[]>
     */
    public function findPricingBySessionIds(array $sessionIds): array;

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

    public function deleteBySessionId(int $sessionId): bool;
}