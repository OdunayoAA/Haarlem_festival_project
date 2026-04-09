<?php

namespace App\Services\Public\Artist;

use App\Models\Database\Artist\Artist;
use App\Models\Database\Artist\ArtistDetails;
use App\Repositories\Artist\IArtistMediaRepository;
use App\Repositories\Artist\IArtistRepository;
use App\Repositories\Artist\ArtistRepository;
use App\Repositories\Artist\ArtistMediaRepository;

final class ArtistService implements IArtistService
{
    public static function createDefault(): self
    {
        return new self(new ArtistRepository(), new ArtistMediaRepository());
    }

    public function __construct(
        private IArtistRepository $artistRepository,
        private IArtistMediaRepository $artistMediaRepository,
    ) {}

    /**
     * @return Artist[]
     */
    public function findAll(): array
    {
        return $this->artistRepository->findAll();
    }

    public function findById(int $id): ?Artist
    {
        return $this->artistRepository->findById($id);
    }

    /**
     * @return Artist[]
     */
    public function findByEventId(int $eventId): array
    {
        return $this->artistRepository->findByEventId($eventId);
    }

    public function findBySlug(string $slug): ?Artist
    {
        return $this->artistRepository->findBySlug($slug);
    }

    // Loads one artist together with its albums, media, schedule, and stats.
    public function getArtistDetailsById(int $artistId): ?ArtistDetails
    {
        $artist = $this->artistRepository->findById($artistId);

        return $artist === null ? null : $this->artistDetails($artist);
    }

    // Loads one artist by slug together with its albums, media, schedule, and stats.
    public function getArtistDetailsBySlug(string $slug): ?ArtistDetails
    {
        $artist = $this->artistRepository->findBySlug($slug);

        return $artist === null ? null : $this->artistDetails($artist);
    }

    /**
     * @param int[] $eventIds
     * @return array<int, Artist[]>
     */
    public function findByEventIdsGrouped(array $eventIds): array
    {
        return $this->artistRepository->findByEventIdsGrouped($eventIds);
    }

    public function findAlbumsByEventId(int $eventId): array
    {
        return $this->artistRepository->findAlbumsByEventId($eventId);
    }

    public function create(Artist $artist): int
    {
        return $this->artistRepository->create($artist);
    }

    public function update(Artist $artist): bool
    {
        return $this->artistRepository->update($artist);
    }

    public function delete(int $id): bool
    {
        return $this->artistRepository->delete($id);
    }

    public function attachToSession(int $sessionId, int $artistId): bool
    {
        return $this->artistRepository->attachToSession($sessionId, $artistId);
    }

    public function detachFromSession(int $sessionId, int $artistId): bool
    {
        return $this->artistRepository->detachFromSession($sessionId, $artistId);
    }

    // Loads artists filtered by the stored artist type.
    public function findByType(string $type): array
    {
        return $this->artistRepository->findByType($type);
    }

    /**
     * @return Artist[]
     */
    public function findForDanceCms(): array
    {
        return $this->artistRepository->findForDanceCms();
    }

    /**
     * @return int[]
     */
    public function findSessionIdsByArtistId(int $artistId): array
    {
        return $this->artistRepository->findSessionIdsByArtistId($artistId);
    }

    /**
     * @return int[]
     */
    public function findArtistIdsBySessionId(int $sessionId): array
    {
        return $this->artistRepository->findArtistIdsBySessionId($sessionId);
    }

    /**
     * @return string[]
     */
    public function findDistinctTypes(): array
    {
        return $this->artistRepository->findDistinctTypes();
    }

    /**
     * @param int[] $artistIds
     */
    public function replaceSessionArtists(int $sessionId, array $artistIds): void
    {
        $this->artistRepository->replaceSessionArtists($sessionId, $artistIds);
    }

    // Builds the typed artist details used by the public and CMS flows.
    private function artistDetails(Artist $artist): ArtistDetails
    {
        $artistId = (int) ($artist->id ?? 0);

        return new ArtistDetails(
            artist: $artist,
            albums: $artistId > 0 ? $this->artistRepository->findAlbumsByArtistId($artistId) : [],
            media: $artistId > 0 ? $this->artistMediaRepository->findByArtistId($artistId) : [],
            schedule: $artistId > 0 ? $this->artistRepository->findScheduleByArtistId($artistId) : [],
            stats: $artistId > 0 ? $this->artistRepository->findStatsByArtistId($artistId) : [],
        );
    }
}

