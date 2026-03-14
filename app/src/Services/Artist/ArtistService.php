<?php

namespace App\Services\Artist;

use App\Repositories\Artist\ArtistRepository;
use App\Services\Artist\IArtistService;

class ArtistService implements IArtistService
{
    /** @return array[] */
    public function findByEventId(int $eventId): array
    {
        $repo = new ArtistRepository();
        return $repo->findByEventId($eventId);
    }

    /**
     * @param  int[]           $eventIds
     * @return array<int, array[]> keyed by event_id
     */
    public function findByEventIds(array $eventIds): array
    {
        $repo = new ArtistRepository();
        return $repo->findByEventIds($eventIds);
    }

    /** @return array[] */
    public function findAlbumsByEventId(int $eventId): array
    {
        $repo = new ArtistRepository();
        return $repo->findAlbumsByEventId($eventId);
    }

    public function create(array $data): int
    {
        $repo = new ArtistRepository();
        return $repo->create($data);
    }

    public function attachToSession(int $sessionId, int $artistId): void
    {
        $repo = new ArtistRepository();
        $repo->attachToSession($sessionId, $artistId);
    }

    public function detachFromSession(int $sessionId, int $artistId): void
    {
        $repo = new ArtistRepository();
        $repo->detachFromSession($sessionId, $artistId);
    }
}
