<?php

namespace App\Services\Session;

use App\Models\Session;
use App\Models\SessionWithLocation;
use App\Models\SessionWithLocationAndHall;

interface ISessionService
{
    /**
     * @return SessionWithLocation[]
     */
    public function findByEventIdWithLocation(int $eventId): array;

    /**
     * @return SessionWithLocationAndHall[]
     */
    public function findByEventIdWithLocationAndHall(int $eventId): array;

    /**
     * @param int[] $eventIds
     * @return array<int, Session[]>
     */
    public function findGroupedByEventIds(array $eventIds, int $limit = 3): array;

    public function create(Session $session): int;

    public function update(Session $session): bool;

    public function delete(int $id): bool;

    public function deleteByEventId(int $eventId): bool;
}