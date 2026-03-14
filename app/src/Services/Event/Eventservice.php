<?php

namespace App\Services\Event;

use App\Models\Event;
use App\Repositories\Event\IEventRepository;
use App\Repositories\Event\EventRepository;
use App\Services\Event\IEventService;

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

    /** @return Event[] */
    public function findByType(string $eventType): array
    {
        return $this->repo()->findByType($eventType);
    }

    /** @return array[] */
    public function findYummyCards(): array
    {
        return $this->repo()->findYummyCards();
    }

    /** @return string[] */
    public function findYummyCuisines(): array
    {
        return $this->repo()->findYummyCuisines();
    }

    /**
     * @param  int[]   $ids
     * @return Event[] keyed by event id
     */
    public function findByIds(array $ids): array
    {
        return $this->repo()->findByIds($ids);
    }

    /** @return array[] */
    public function findAll(): array
    {
        return $this->repo()->findAll();
    }

    public function create(array $data, int $createdBy): int
    {
        return $this->repo()->create([...$data, 'created_by' => $createdBy]);
    }

    public function update(int $id, array $data): void
    {
        $this->repo()->update($id, $data);
    }

    public function delete(int $id): void
    {
        $this->repo()->delete($id);
    }
}
