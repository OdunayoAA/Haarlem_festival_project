<?php

namespace App\Repositories\Session;

interface ISessionRepository
{
    /** @return array<int, \App\Models\Session> */
    public function findByEventId(int $eventId): array;

    /** @return array<int, array<string,mixed>> */
    public function findDetailedByEventId(int $eventId): array;
    
    public function findGroupedByEventIds(array $eventIds, int $limit = 2): array;

}
