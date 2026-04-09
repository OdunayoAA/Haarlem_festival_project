<?php

namespace App\Services\Public\Event;

use App\Models\Database\Event\Event;
use App\Repositories\Event\IEventRepository;
use App\Repositories\Event\EventRepository;

class EventService implements IEventService
{
    public static function createDefault(): self
    {
        return new self(new EventRepository());
    }

    public function __construct(private IEventRepository $eventRepository) {}

    public function findById(int $id): ?Event
    {
        return $this->eventRepository->findEventById($id);
    }

    public function findBySlug(string $slug): ?Event
    {
        return $this->eventRepository->findEventBySlug($slug);
    }

    /**
     * @return Event[]
     */
    public function findByType(string $eventType): array
    {
        return $this->eventRepository->findEventsByTypeSlug($eventType);
    }

    public function getHero(int $eventId): ?\App\Models\Public\Yummy\YummyHero
    {
        return $this->eventRepository->findYummyHeroByEventId($eventId);
    }

    /**
     * @param int[] $ids
     * @return array<int, Event>
     */
    public function findByIds(array $ids): array
    {
        return $this->eventRepository->findEventsByIds($ids);
    }

    /**
     * @return Event[]
     */
    public function findAll(): array
    {
        return $this->eventRepository->findAllEvents();
    }

    public function create(Event $event): int
    {
        return $this->eventRepository->createEvent($event);
    }

    public function update(Event $event): bool
    {
        return $this->eventRepository->updateEvent($event);
    }

    public function delete(int $id): bool
    {
        return $this->eventRepository->deleteEventById($id);
    }
}

