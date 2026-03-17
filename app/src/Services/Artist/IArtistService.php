<?php

namespace App\Services\Artist;

use App\Models\Artist;
use App\Models\ArtistAlbum;

interface IArtistService
{
    /**
     * @return Artist[]
     */
    public function findByEventId(int $eventId): array;

    /**
     * @param int[] $eventIds
     * @return array<int, Artist[]>
     */
    public function findByEventIdsGrouped(array $eventIds): array;

    /**
     * @return ArtistAlbum[]
     */
    public function findAlbumsByEventId(int $eventId): array;

    public function create(Artist $artist): int;

    public function attachToSession(int $sessionId, int $artistId): bool;

    public function detachFromSession(int $sessionId, int $artistId): bool;

    public function findByType(string $type): array;
}