<?php

namespace App\Services\Session;

use App\Models\Session;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;

class SessionService implements ISessionService
{
    private function repo(): ISessionRepository
    {
        return new SessionRepository();
    }

    public function findGroupedByEventIds(array $eventIds, int $limit = 3): array
    {
        return $this->repo()->findByEventIdsGrouped($eventIds, $limit);
    }

    public function findByEventIdWithLocation(int $eventId): array
    {
        // details repository removed; return empty to avoid breaking callers
        return [];
    }

    public function findByEventIdWithLocationAndHall(int $eventId): array
    {
        // details repository removed; return empty to avoid breaking callers
        return [];
    }

    public function create(Session $session): int
    {
        return $this->repo()->create($session);
    }

    public function update(Session $session): bool
    {
        return $this->repo()->update($session);
    }

    public function delete(int $id): bool
    {
        return $this->repo()->delete($id);
    }

    public function deleteByEventId(int $eventId): bool
    {
        return $this->repo()->deleteByEventId($eventId);
    }
}
