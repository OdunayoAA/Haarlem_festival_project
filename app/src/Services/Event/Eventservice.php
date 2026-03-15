<?php

namespace App\Services\Event;

use App\Models\Event;
use App\Repositories\Event\IEventRepository;
use App\Repositories\Event\EventRepository;

class EventService implements IEventService
{
    private function repo(): IEventRepository
    {
        return new EventRepository();
    }

    public function findById(int $id): ?Event
    {
        return $this->repo()->findById($id);
    }

    public function findBySlug(string $slug): ?Event
    {
        return $this->repo()->findBySlug($slug);
    }

    /**
     * @return Event[]
     */
    public function findByType(string $eventType): array
    {
        return $this->repo()->findByType($eventType);
    }

    public function getHero(int $eventId): ?\App\Models\Yummy\YummyHero
    {
        return $this->repo()->getHero($eventId);
    }

    /**
     * @param int[] $ids
     * @return array<int, Event>
     */
    public function findByIds(array $ids): array
    {
        return $this->repo()->findByIds($ids);
    }

    /**
     * @return Event[]
     */
    public function findAll(): array
    {
        return $this->repo()->findAll();
    }

    public function create(Event $event): int
    {
        return $this->repo()->create($event);
    }

    public function update(Event $event): bool
    {
        return $this->repo()->update($event);
    }

    public function delete(int $id): bool
    {
        return $this->repo()->delete($id);
    }
}
