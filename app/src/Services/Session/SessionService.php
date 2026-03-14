<?php

namespace App\Services\Session;

use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Services\Session\ISessionService;

class SessionService implements ISessionService
{
    private function repo(): ISessionRepository
    {
        return new SessionRepository();
    }

    /** @return array[] rows with location joined */
    public function findByEventIdWithLocation(int $eventId): array
    {
        return $this->repo()->findByEventIdWithLocation($eventId);
    }

    /** @return array[] rows with location + hall joined (Jazz) */
    public function findByEventIdWithLocationAndHall(int $eventId): array
    {
        return $this->repo()->findByEventIdWithLocationAndHall($eventId);
    }

    /**
     * @param  int[]           $eventIds
     * @return array<int, array[]> keyed by event_id
     */
    public function findGroupedByEventIds(array $eventIds, int $limit = 3): array
    {
        return $this->repo()->findGroupedByEventIds($eventIds, $limit);
    }

    public function create(array $data): int
    {
        return $this->repo()->create($data);
    }

    public function update(int $id, array $data): void
    {
        $this->repo()->update($id, $data);
    }

    public function delete(int $id): void
    {
        $this->repo()->delete($id);
    }

    public function deleteByEventId(int $eventId): void
    {
        $this->repo()->deleteByEventId($eventId);
    }
}
