<?php

namespace App\Repositories\Event;

use App\Models\Event;

interface IEventRepository
{
    public function findById(int $id): ?Event;
    public function findBySlug(string $slug): ?Event;
    public function findByType(string $eventType): array;
    public function findYummyCards(): array;
    public function findYummyCuisines(): array;
    public function findByIds(array $ids): array;
    public function findAll(): array;
    public function create(array $data): int;
    public function update(int $id, array $data): void;
    public function delete(int $id): void;
}
