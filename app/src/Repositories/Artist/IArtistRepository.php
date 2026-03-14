<?php

namespace App\Repositories\Artist;

interface IArtistRepository
{
    public function findByEventId(int $eventId): array;
    public function findByEventIds(array $eventIds): array;
    public function findAlbumsByEventId(int $eventId): array;
    public function create(array $data): int;
    public function attachToSession(int $sessionId, int $artistId): void;
    public function detachFromSession(int $sessionId, int $artistId): void;
}