<?php

namespace App\Repositories\Ticket;

interface ITicketRepository
{
    public function findPricingByEventId(int $eventId): array;
    public function findMinPriceByEventIds(array $eventIds): array;
    public function findRegularPriceRangeByEventIds(array $eventIds): array;
    public function createPrice(array $data): int;
    public function updatePrice(int $id, array $data): void;
    public function deleteBySessionId(int $sessionId): void;
}
