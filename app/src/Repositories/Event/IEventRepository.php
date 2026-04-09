<?php

namespace App\Repositories\Event;

use App\Models\Database\Event\Event;

interface IEventRepository
{
    public function findEventById(int $id): ?Event;

    public function findEventBySlug(string $slug): ?Event;

    /**
     * @return Event[]
     */
    public function findEventsByTypeSlug(string $eventType): array;

    public function findYummyHeroByEventId(int $eventId): ?\App\Models\Public\Yummy\YummyHero;

    /**
     * @param int[] $ids
     * @return array<int, Event>
     */
    public function findEventsByIds(array $ids): array;

    /**
     * @return Event[]
     */
    public function findAllEvents(): array;

    public function createEvent(Event $event): int;

    public function updateEvent(Event $event): bool;

    public function deleteEventById(int $id): bool;
}

