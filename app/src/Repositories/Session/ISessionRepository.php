<?php

namespace App\Repositories\Session;

interface ISessionRepository
{
    public function findByEventIdWithLocation(int $eventId): array;
    public function findByEventIdWithLocationAndHall(int $eventId): array;
    public function findGroupedByEventIds(array $eventIds, int $limit = 3): array;
    public function create(array $data): int;
    public function update(int $id, array $data): void;
    public function delete(int $id): void;
    public function deleteByEventId(int $eventId): void;
}
