<?php

namespace App\Repositories\Artist;

use App\Framework\BaseRepository;
use App\Models\Artist;
use App\Models\ArtistAlbum;

class ArtistRepository extends BaseRepository implements IArtistRepository
{
    private const ARTIST_SELECT_FIELDS = '
        a.id,
        a.name,
        a.type,
        a.slug,
        a.image_url,
        a.short_description
    ';

    private const ALBUM_SELECT_FIELDS = '
        aa.id,
        aa.artist_id,
        aa.title,
        aa.release_date,
        aa.description,
        aa.cover_image,
        aa.listen_url,
        aa.sort_order,
        aa.button_text,
        a.name AS artist_name
    ';

    private function mapRowToArtist(array $row): Artist
    {
        return Artist::fromRow($row);
    }

    private function mapRowToArtistAlbum(array $row): ArtistAlbum
    {
        return ArtistAlbum::fromRow($row);
    }

    /**
     * @return Artist[]
     */
    public function findByEventId(int $eventId): array
    {
        $rows = $this->fetchAll(
            'SELECT DISTINCT ' . self::ARTIST_SELECT_FIELDS . '
             FROM artists a
             JOIN session_artists sa ON sa.artist_id = a.id
             JOIN sessions s ON s.id = sa.session_id
             WHERE s.event_id = ?
             ORDER BY a.name ASC',
            [$eventId]
        );

        return array_map(
            fn(array $row): Artist => $this->mapRowToArtist($row),
            $rows
        );
    }

    public function findBySlug(string $slug): ?Artist
    {
        $row = $this->fetch(
            'SELECT ' . self::ARTIST_SELECT_FIELDS . '
             FROM artists a
             WHERE a.slug = ?
             LIMIT 1',
            [$slug]
        );

        return $row ? $this->mapRowToArtist($row) : null;
    }
    
    /**
     * @param int[] $eventIds
     * @return array<int, Artist[]>
     */
    public function findByEventIdsGrouped(array $eventIds): array
    {
        if ($eventIds === []) {
            return [];
        }

        $placeholders = $this->buildPlaceholders($eventIds);

        $rows = $this->fetchAll(
            'SELECT DISTINCT
                s.event_id,
                ' . self::ARTIST_SELECT_FIELDS . '
             FROM artists a
             JOIN session_artists sa ON sa.artist_id = a.id
             JOIN sessions s ON s.id = sa.session_id
             WHERE s.event_id IN (' . $placeholders . ')
             ORDER BY s.event_id ASC, a.name ASC',
            $eventIds
        );

        $grouped = [];

        foreach ($rows as $row) {
            $eventId = (int) $row['event_id'];
            $grouped[$eventId][] = $this->mapRowToArtist($row);
        }

        return $grouped;
    }

    /**
     * @return ArtistAlbum[]
     */

    public function findAlbumsByArtistId(int $artistId): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::ALBUM_SELECT_FIELDS . '
             FROM artist_albums aa
             JOIN artists a ON a.id = aa.artist_id
             WHERE aa.artist_id = ?
             ORDER BY aa.sort_order ASC, aa.id ASC',
            [$artistId]
        );

        return array_map(
            fn(array $row): ArtistAlbum => $this->mapRowToArtistAlbum($row),
            $rows
        );
    }

    public function findScheduleByArtistId(int $artistId): array
    {
        return $this->fetchAll(
            'SELECT
                s.id AS session_id,
                s.event_id,
                s.session_date,
                s.start_time,
                s.end_time,
                e.title AS event_title,
                e.slug AS event_slug,
                e.hero_image,
                l.name AS location_name,
                l.address AS location_address,
                MIN(tp.price) AS min_price
             FROM session_artists sa
             JOIN sessions s ON s.id = sa.session_id
             JOIN events e ON e.id = s.event_id
             LEFT JOIN locations l ON l.id = s.location_id
             LEFT JOIN ticket_prices tp ON tp.session_id = s.id
             WHERE sa.artist_id = ?
             GROUP BY
                s.id,
                s.event_id,
                s.session_date,
                s.start_time,
                s.end_time,
                e.title,
                e.slug,
                e.hero_image,
                l.name,
                l.address
             ORDER BY s.session_date ASC, s.start_time ASC',
            [$artistId]
        );
    }

    public function findAlbumsByEventId(int $eventId): array
    {
        $rows = $this->fetchAll(
            'SELECT DISTINCT ' . self::ALBUM_SELECT_FIELDS . '
             FROM artist_albums aa
             JOIN artists a ON a.id = aa.artist_id
             JOIN session_artists sa ON sa.artist_id = a.id
             JOIN sessions s ON s.id = sa.session_id
             WHERE s.event_id = ?
             ORDER BY aa.sort_order ASC, aa.id ASC',
            [$eventId]
        );

        return array_map(
            fn(array $row): ArtistAlbum => $this->mapRowToArtistAlbum($row),
            $rows
        );
    }

    public function create(Artist $artist): int
    {
        $this->exec(
            'INSERT INTO artists (name, type) VALUES (?, ?)',
            [
                $artist->name,
                $artist->type,
            ]
        );

        return $this->insertId();
    }

    public function attachToSession(int $sessionId, int $artistId): bool
    {
        return $this->exec(
            'INSERT IGNORE INTO session_artists (session_id, artist_id) VALUES (?, ?)',
            [$sessionId, $artistId]
        );
    }

    public function detachFromSession(int $sessionId, int $artistId): bool
    {
        return $this->exec(
            'DELETE FROM session_artists WHERE session_id = ? AND artist_id = ?',
            [$sessionId, $artistId]
        );
    }

    public function findByType(string $type): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::ARTIST_SELECT_FIELDS . '
             FROM artists a
             WHERE a.type = ?
             ORDER BY a.name ASC',
            [$type]
        );

        return array_map(
            fn(array $row): Artist => $this->mapRowToArtist($row),
            $rows
        );
    }
}