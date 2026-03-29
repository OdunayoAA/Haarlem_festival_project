<?php

namespace App\Services\Artist;

use App\Models\Artist;
use App\Models\ArtistAlbum;

interface IArtistService
{
    /**
     * @return Artist[]
     */
    public function findAll(): array;

    public function findById(int $id): ?Artist;

    /**
     * @return Artist[]
     */
    public function findByEventId(int $eventId): array;

    /**
     * @param int[] $eventIds
     * @return array<int, Artist[]>
     */
    public function findByEventIdsGrouped(array $eventIds): array;

    public function findBySlug(string $slug): ?Artist;

    public function findAlbumsByArtistId(int $artistId): array;

    /**
     * @return \App\Models\Dance\DanceArtistScheduleItem[]
     */
    public function findScheduleByArtistId(int $artistId): array;

    public function findMediaByArtistId(int $artistId): array;

    public function findStatsByArtistId(int $artistId): array;

    /**
     * @return ArtistAlbum[]
     */
    public function findAlbumsByEventId(int $eventId): array;

    public function create(Artist $artist): int;

    public function update(Artist $artist): bool;

    public function delete(int $id): bool;

    public function attachToSession(int $sessionId, int $artistId): bool;

    public function detachFromSession(int $sessionId, int $artistId): bool;

    public function findByType(string $type): array;

    /**
     * @return Artist[]
     */
    public function findForDanceCms(): array;

    /**
     * @return int[]
     */
    public function findSessionIdsByArtistId(int $artistId): array;

    /**
     * @return int[]
     */
    public function findArtistIdsBySessionId(int $sessionId): array;

    /**
     * @return string[]
     */
    public function findDistinctTypes(): array;

    /**
     * @param int[] $artistIds
     */
    public function replaceSessionArtists(int $sessionId, array $artistIds): void;
}

