<?php

namespace App\Repositories\Ticket;

interface ITicketRepository
{
    /**
     * @param int $eventId
     * @return array<int, array{ticket_type:string,price:float,discount:float}>
     */
    public function findPricingByEventId(int $eventId): array;

    /**
     * @param int[] $eventIds
     * @return array<int, float> keyed by event_id
     */
    public function findMinPriceByEventIds(array $eventIds): array;

    /**
     * Regular ticket (ticket_type_id = 1) price range per event.
     * @param int[] $eventIds
     * @return array<int, array{min: float|null, max: float|null}>
     */
    public function findRegularPriceRangeByEventIds(array $eventIds): array;

}
