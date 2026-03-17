<?php

namespace App\Services\Artist;

use App\Models\Artist;
use App\Repositories\Artist\ArtistRepository;

class ArtistService implements IArtistService
{
    private function repo(): ArtistRepository
    {
        return new ArtistRepository();
    }

    /**
     * @return Artist[]
     */
    public function findByEventId(int $eventId): array
    {
        return $this->repo()->findByEventId($eventId);
    }

    /**
     * @param int[] $eventIds
     * @return array<int, Artist[]>
     */
    public function findByEventIdsGrouped(array $eventIds): array
    {
        return $this->repo()->findByEventIdsGrouped($eventIds);
    }

    public function findAlbumsByEventId(int $eventId): array
    {
        return $this->repo()->findAlbumsByEventId($eventId);
    }

    public function create(Artist $artist): int
    {
        return $this->repo()->create($artist);
    }

    public function attachToSession(int $sessionId, int $artistId): bool
    {
        return $this->repo()->attachToSession($sessionId, $artistId);
    }

    public function detachFromSession(int $sessionId, int $artistId): bool
    {
        return $this->repo()->detachFromSession($sessionId, $artistId);
    }

    //return artist by typr
    public function findByType(string $type): array
    {
        return $this->repo()->findByType($type);
    }
}