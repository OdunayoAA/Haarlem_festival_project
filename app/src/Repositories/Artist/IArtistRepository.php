<?php

namespace App\Repositories\Artist;

use App\Models\Database\Artist\Artist;
use App\Models\Database\Artist\ArtistAlbum;
use App\Models\Public\Dance\ArtistStat;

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
     * @return Artist[]
     */
    // Loads the artists managed by the Dance artist CMS.
    public function findForDanceCms(): array;

    /**
     * @return int[]
     */
    // Loads the session ids currently linked to one artist.
    public function findSessionIdsByArtistId(int $artistId): array;

    /**
     * @return int[]
     */
    // Loads the artist ids currently linked to one session.
    public function findArtistIdsBySessionId(int $sessionId): array;

    /**
     * @return string[]
     */
    // Loads the distinct artist types used in the shared DB.
    public function findDistinctTypes(): array;

    /**
     * @param int[] $artistIds
     */
    // Replaces the stored artist links for one session with the submitted CMS selection.
    public function replaceSessionArtists(int $sessionId, array $artistIds): void;

    /**
     * @param ArtistAlbum[] $albums
     */
    // Replaces the stored album rows for one artist with the submitted editor content.
    public function replaceAlbumsForArtist(int $artistId, array $albums): void;

    /**
     * @param ArtistStat[] $stats
     */
    // Replaces the stored stat rows for one artist with the submitted editor content.
    public function replaceStatsForArtist(int $artistId, array $stats): void;
}