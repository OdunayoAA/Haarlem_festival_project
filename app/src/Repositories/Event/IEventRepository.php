<?php

namespace App\Repositories\Event;

use App\Enums\EventType;
use App\Models\Event as EventModel;

interface IEventRepository
{
    /** @return array<int, EventModel> */
    public function findByType(EventType $type): array;

    public function findById(int $id): ?EventModel;

    /**
     * @param int[] $eventIds
     * @return array<int, array<int,string>> map event_id => list of cuisine names
     */
    public function findCuisinesByEventIds(array $eventIds): array;
}
