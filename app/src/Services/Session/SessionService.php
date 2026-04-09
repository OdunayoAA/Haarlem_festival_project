<?php

namespace App\Services\Session;

use App\Models\Database\Event\Session;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;

class SessionService implements ISessionService
{
    public static function createDefault(): self
    {
        return new self(new SessionRepository());
    }

    public function __construct(private ISessionRepository $sessionRepository) {}

    public function findGroupedByEventIds(array $eventIds, int $limit = 3): array
    {
        return $this->sessionRepository->findByEventIdsGrouped($eventIds, $limit);
    }

    public function findByEventIdWithLocation(int $eventId): array
    {
        return $this->sessionRepository->findByEventId($eventId);
    }

    public function findByEventIdWithLocationAndHall(int $eventId): array
    {
        return $this->sessionRepository->findByEventId($eventId);
    }

    public function create(Session $session): int
    {
        return $this->sessionRepository->create($session);
    }

    public function update(Session $session): bool
    {
        return $this->sessionRepository->update($session);
    }

    public function delete(int $id): bool
    {
        return $this->sessionRepository->delete($id);
    }

    public function deleteByEventId(int $eventId): bool
    {
        return $this->sessionRepository->deleteByEventId($eventId);
    }
}
