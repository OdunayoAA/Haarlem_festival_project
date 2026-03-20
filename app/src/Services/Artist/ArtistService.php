<?php

namespace App\Services\Artist;

use App\Models\Artist;
use App\Repositories\Artist\ArtistRepository;
use App\Repositories\Artist\ArtistMediaRepository;

class ArtistService implements IArtistService
{
    private function repo(): ArtistRepository
    {
        return new ArtistRepository();
    }

    /**
     * @return Artist[]
     */
    public function findAll(): array
    {
        return $this->repo()->findAll();
    }

    public function findById(int $id): ?Artist
    {
        return $this->repo()->findById($id);
    }

    /**
     * @return Artist[]
     */
    public function findByEventId(int $eventId): array
    {
        return $this->repo()->findByEventId($eventId);
    }

    public function findBySlug(string $slug): ?Artist
    {
        return $this->repo()->findBySlug($slug);
    }

    public function findAlbumsByArtistId(int $artistId): array
    {
        return $this->repo()->findAlbumsByArtistId($artistId);
    }

    public function findScheduleByArtistId(int $artistId): array
    {
        return $this->repo()->findScheduleByArtistId($artistId);
    }

    public function findMediaByArtistId(int $artistId): array
    {
        return (new ArtistMediaRepository())->findByArtistId($artistId);
    }

    public function findStatsByArtistId(int $artistId): array{
        return $this->repo()->findStatsByArtistId($artistId);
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

    public function update(Artist $artist): bool
    {
        return $this->repo()->update($artist);
    }

    public function delete(int $id): bool
    {
        return $this->repo()->delete($id);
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

    /**
     * @return int[]
     */
    public function findSessionIdsByArtistId(int $artistId): array
    {
        return $this->repo()->findSessionIdsByArtistId($artistId);
    }

    /**
     * @return string[]
     */
    public function findDistinctTypes(): array
    {
        return $this->repo()->findDistinctTypes();
    }
}
