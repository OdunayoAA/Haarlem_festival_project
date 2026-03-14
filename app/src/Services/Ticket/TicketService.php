<?php

namespace App\Services\Ticket;

use App\Models\TicketPrice;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;

class TicketService implements ITicketService
{
    private function repo(): ITicketRepository
    {
        return new TicketRepository();
    }

    /**
     * @return TicketPrice[]
     */
    public function findPricingByEventId(int $eventId): array
    {
        return $this->repo()->findPricingByEventId($eventId);
    }

    /**
     * @param int[] $eventIds
     * @return array<int, float>
     */
    public function findMinPriceByEventIds(array $eventIds): array
    {
        return $this->repo()->findMinPriceByEventIds($eventIds);
    }

    /**
     * @param int[] $eventIds
     * @return array<int, array{min: float|null, max: float|null}>
     */
    public function findRegularPriceRangeByEventIds(array $eventIds): array
    {
        return $this->repo()->findRegularPriceRangeByEventIds($eventIds);
    }

    public function createPrice(TicketPrice $ticketPrice): int
    {
        return $this->repo()->createPrice($ticketPrice);
    }

    public function updatePrice(TicketPrice $ticketPrice): bool
    {
        return $this->repo()->updatePrice($ticketPrice);
    }

    public function deleteBySessionId(int $sessionId): bool
    {
        return $this->repo()->deleteBySessionId($sessionId);
    }
}