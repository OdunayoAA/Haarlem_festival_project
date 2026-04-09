<?php

namespace App\Services\Commerce\Ticket;

use App\Models\Database\Commerce\TicketPrice;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;

class TicketService implements ITicketService
{
    public static function createDefault(): self
    {
        return new self(new TicketRepository());
    }

    public function __construct(private ITicketRepository $ticketRepository) {}

    /**
     * @return TicketPrice[]
     */
    public function findPricingByEventId(int $eventId): array
    {
        return $this->ticketRepository->findTicketPricesByEventId($eventId);
    }

    /**
     * @param int[] $sessionIds
     * @return array<int, TicketPrice[]>
     */
    public function findPricingBySessionIds(array $sessionIds): array
    {
        return $this->ticketRepository->findTicketPricesBySessionIds($sessionIds);
    }

    /**
     * @param int[] $eventIds
     * @return array<int, float>
     */
    public function findMinPriceByEventIds(array $eventIds): array
    {
        return $this->ticketRepository->findMinimumTicketPriceByEventIds($eventIds);
    }

    /**
     * @param int[] $eventIds
     * @return array<int, array{min: float|null, max: float|null}>
     */
    public function findRegularPriceRangeByEventIds(array $eventIds): array
    {
        return $this->ticketRepository->findRegularTicketPriceRangesByEventIds($eventIds);
    }

    public function createPrice(TicketPrice $ticketPrice): int
    {
        return $this->ticketRepository->createPrice($ticketPrice);
    }

    public function updatePrice(TicketPrice $ticketPrice): bool
    {
        return $this->ticketRepository->updatePrice($ticketPrice);
    }

    public function deleteBySessionId(int $sessionId): bool
    {
        return $this->ticketRepository->deleteBySessionId($sessionId);
    }
}

