<?php

namespace App\Services\Event;

use App\Models\Event;

interface IEventService
{
    public function findById(int $id): ?Event;
    public function findBySlug(string $slug): ?Event;
    /** @return Event[] */
    public function findByType(string $eventType): array;
    public function findYummyCards(): array;
    public function findYummyCuisines(): array;
    /** @return Event[] keyed by id */
    public function findByIds(array $ids): array;
    /** @return array[] */
    public function findAll(): array;
    public function create(array $data, int $createdBy): int;
    public function update(int $id, array $data): void;
    public function delete(int $id): void;
}
