<?php

namespace App\Services\Public\Event;

use App\Models\Database\Event\Event;

interface IEventService
{
    public function findById(int $id): ?Event;

    public function findBySlug(string $slug): ?Event;

    /**
     * @return Event[]
     */
    public function findByType(string $eventType): array;

    public function getHero(int $eventId): ?\App\Models\Public\Yummy\YummyHero;

    /**
     * @param int[] $ids
     * @return array<int, Event>
     */
    public function findByIds(array $ids): array;

    /**
     * @return Event[]
     */
    public function findAll(): array;

    public function create(Event $event): int;

    public function update(Event $event): bool;

    public function delete(int $id): bool;
}

