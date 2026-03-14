<?php

namespace App\Services\Ticket;

use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;
use App\Services\Ticket\ITicketService;

class TicketService implements ITicketService
{
    private function repo(): ITicketRepository
    {
        return new TicketRepository();
    }

    /** @return array[] */
    public function findPricingByEventId(int $eventId): array
    {
        return $this->repo()->findPricingByEventId($eventId);
    }

    /**
     * @param  int[]             $eventIds
     * @return array<int, float> keyed by event_id
     */
    public function findMinPriceByEventIds(array $eventIds): array
    {
        return $this->repo()->findMinPriceByEventIds($eventIds);
    }

    /**
     * @param  int[] $eventIds
     * @return array<int, array{min: float|null, max: float|null}>
     */
    public function findRegularPriceRangeByEventIds(array $eventIds): array
    {
        return $this->repo()->findRegularPriceRangeByEventIds($eventIds);
    }

    public function createPrice(array $data): int
    {
        return $this->repo()->createPrice($data);
    }

    public function updatePrice(int $id, array $data): void
    {
        $this->repo()->updatePrice($id, $data);
    }

    public function deleteBySessionId(int $sessionId): void
    {
        $this->repo()->deleteBySessionId($sessionId);
    }
}
