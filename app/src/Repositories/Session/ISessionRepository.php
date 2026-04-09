<?php

namespace App\Repositories\Session;

use App\Models\Database\Event\Session;

interface ISessionRepository
{
    public function findById(int $id): ?Session;

    /**
     * @return Session[]
     */
    public function findByEventId(int $eventId): array;

    /**
     * @param int[] $eventIds
     * @return Session[]
     */
    public function findByEventIds(array $eventIds): array;

    /**
     * @param int[] $eventIds
     * @return array<int, Session[]>
     */
    public function findByEventIdsGrouped(array $eventIds, int $limit = 3): array;

    /**
     * @param int[] $ids
     * @return array<int, Session>
     */
    public function findByIds(array $ids): array;

    public function create(Session $session): int;

    public function update(Session $session): bool;

    public function updateAvailableSeats(int $id, int $availableSeats): bool;

    public function reconcileAvailableSeats(int $sessionId): void;

    public function delete(int $id): bool;

    public function deleteByEventId(int $eventId): bool;
}

