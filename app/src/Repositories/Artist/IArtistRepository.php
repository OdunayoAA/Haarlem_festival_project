<?php

namespace App\Repositories\Artist;

use App\Models\Artist;
use App\Models\ArtistAlbum;
use App\Models\Dance\ArtistStat;

interface IArtistRepository
{
    /**
     * @return Artist[]
     */
    // Loads every artist for the shared CMS artist library.
    public function findAll(): array;

    // Loads one artist by id for the admin edit flow.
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

    public function findStatsByArtistId(int $artistId): array;

    public function findBySlug(string $slug): ?Artist;

    /**
     * @return ArtistAlbum[]
     */

    public function findAlbumsByArtistId(int $artistId): array;

    public function findScheduleByArtistId(int $artistId): array;

    public function findAlbumsByEventId(int $eventId): array;

    public function create(Artist $artist): int;

    // Updates one shared artist row.
    public function update(Artist $artist): bool;

    // Deletes one shared artist row.
    public function delete(int $id): bool;

    public function attachToSession(int $sessionId, int $artistId): bool;

    public function detachFromSession(int $sessionId, int $artistId): bool;

    public function findByType(string $type): array;

    /**
     * @return int[]
     */
    // Loads the session ids currently linked to one artist.
    public function findSessionIdsByArtistId(int $artistId): array;

    /**
     * @return string[]
     */
    // Loads the distinct artist types used in the shared DB.
    public function findDistinctTypes(): array;
}
