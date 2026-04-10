<?php

namespace App\Repositories\Artist;

use App\Framework\BaseRepository;
use App\Models\Database\Artist\Artist;
use App\Models\Database\Artist\ArtistAlbum;
use App\Models\Public\Dance\ArtistStat;
use App\Models\Public\Dance\DanceArtistScheduleItem;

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

    private function hydrateArtistFromRow(array $artistRow): Artist
    {
        return Artist::fromRow($artistRow);
    }

    private function hydrateArtistAlbumFromRow(array $albumRow): ArtistAlbum
    {
        return ArtistAlbum::fromRow($albumRow);
    }

    /** @return Artist[] */
    // Loads every artist for the shared CMS artist library. //
    public function findAll(): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::ARTIST_SELECT_FIELDS . '
             FROM artists a
             ORDER BY a.name ASC'
        );

        return array_map(
            fn(array $row): Artist => $this->hydrateArtistFromRow($row),
            $rows
        );
    }

    // Loads one artist by id for the admin edit flow. //
    public function findById(int $artistId): ?Artist
    {
        $row = $this->fetch(
            'SELECT ' . self::ARTIST_SELECT_FIELDS . '
             FROM artists a
             WHERE a.id = ?
             LIMIT 1',
            [$artistId]
        );

        return $row ? $this->hydrateArtistFromRow($row) : null;
    }

    /** @return Artist[] */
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
            fn(array $row): Artist => $this->hydrateArtistFromRow($row),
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

        return $row ? $this->hydrateArtistFromRow($row) : null;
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

        $artistsByEventId = [];

        foreach ($rows as $row) {
            $eventId = (int) $row['event_id'];
            $artistsByEventId[$eventId][] = $this->hydrateArtistFromRow($row);
        }

        return $artistsByEventId;
    }

    public function findStatsByArtistId(int $artistId): array
    {
        $rows = $this->fetchAll(
            'SELECT id, artist_id, stat_key, stat_value, stat_label, sort_order
             FROM artist_stats
             WHERE artist_id = ?
             ORDER BY sort_order ASC, id ASC',
            [$artistId]
        );

        return array_map(
            fn(array $row): ArtistStat => ArtistStat::fromRow($row),
            $rows
        );
    }

    /** @return ArtistAlbum[] */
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
            fn(array $row): ArtistAlbum => $this->hydrateArtistAlbumFromRow($row),
            $rows
        );
    }

    public function findScheduleByArtistId(int $artistId): array
    {
        $rows = $this->fetchAll(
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

        return array_map(
            static fn(array $row): DanceArtistScheduleItem => DanceArtistScheduleItem::fromRow($row),
            $rows,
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
            fn(array $row): ArtistAlbum => $this->hydrateArtistAlbumFromRow($row),
            $rows
        );
    }

    public function create(Artist $artist): int
    {
        $this->exec(
            'INSERT INTO artists (name, type, slug, image_url, short_description) VALUES (?, ?, ?, ?, ?)',
            [
                $artist->name,
                $artist->type,
                $artist->slug,
                $artist->imageUrl,
                $artist->shortDescription,
            ]
        );

        return $this->insertId();
    }

    // Updates one shared artist row. //
    public function update(Artist $artist): bool
    {
        return $this->exec(
            'UPDATE artists
             SET name = ?, type = ?, slug = ?, image_url = ?, short_description = ?
             WHERE id = ?',
            [
                $artist->name,
                $artist->type,
                $artist->slug,
                $artist->imageUrl,
                $artist->shortDescription,
                $artist->id,
            ]
        );
    }

    // Deletes one shared artist row. //
    public function delete(int $artistId): bool
    {
        return $this->exec(
            'DELETE FROM artists WHERE id = ?',
            [$artistId]
        );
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
            fn(array $row): Artist => $this->hydrateArtistFromRow($row),
            $rows
        );
    }

    /** @return Artist[] */
    // Loads the artists managed by the Dance artist CMS template. //
    public function findForDanceCms(): array
    {
        $rows = $this->fetchAll(
            'SELECT DISTINCT ' . self::ARTIST_SELECT_FIELDS . '
             FROM artists a
             JOIN pages p ON p.slug = a.slug
             JOIN cms_page_definitions pd ON pd.id = p.page_definition_id
             WHERE pd.code = ? AND p.event_type_id = ?
             ORDER BY a.name ASC',
            ['detail-dance-artist', 3]
        );

        return array_map(
            fn(array $row): Artist => $this->hydrateArtistFromRow($row),
            $rows
        );
    }

    /** @return int[] */
    // Loads the session ids currently linked to one artist. //
    public function findSessionIdsByArtistId(int $artistId): array
    {
        $rows = $this->fetchAll(
            'SELECT session_id
             FROM session_artists
             WHERE artist_id = ?
             ORDER BY session_id ASC',
            [$artistId]
        );

        return array_map(
            static fn(array $row): int => (int) ($row['session_id'] ?? 0),
            $rows
        );
    }

    /** @return int[] */
    // Loads the artist ids currently linked to one session. //
    public function findArtistIdsBySessionId(int $sessionId): array
    {
        $rows = $this->fetchAll(
            'SELECT artist_id
             FROM session_artists
             WHERE session_id = ?
             ORDER BY artist_id ASC',
            [$sessionId]
        );

        return array_map(
            static fn(array $row): int => (int) ($row['artist_id'] ?? 0),
            $rows
        );
    }

    /** @return string[] */
    // Loads the distinct artist types used in the shared DB. //
    public function findDistinctTypes(): array
    {
        $rows = $this->fetchAll(
            "SELECT DISTINCT type
             FROM artists
             WHERE type IS NOT NULL AND TRIM(type) <> ''
             ORDER BY type ASC"
        );

        return array_map(
            static fn(array $row): string => (string) ($row['type'] ?? ''),
            $rows
        );
    }

    /** @param int[] $artistIds */
    // Replaces the stored session artist links for one session. //
    public function replaceSessionArtists(int $sessionId, array $artistIds): void
    {
        $this->exec('DELETE FROM session_artists WHERE session_id = ?', [$sessionId]);

        foreach (array_values(array_unique($artistIds)) as $artistId) {
            if ($artistId <= 0) {
                continue;
            }

            $this->exec(
                'INSERT INTO session_artists (session_id, artist_id) VALUES (?, ?)',
                [$sessionId, $artistId]
            );
        }
    }

    /** @param ArtistAlbum[] $albums */
    // Replaces the stored album rows for one artist with the submitted editor content. //
    public function replaceAlbumsForArtist(int $artistId, array $albums): void
    {
        $this->exec('DELETE FROM artist_albums WHERE artist_id = ?', [$artistId]);

        foreach ($albums as $album) {
            $this->exec(
                'INSERT INTO artist_albums (artist_id, title, release_date, description, cover_image, listen_url, sort_order, button_text)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $artistId,
                    $album->title,
                    $album->releaseDate !== '' ? $album->releaseDate : null,
                    $album->description !== '' ? $album->description : null,
                    $album->coverImage !== '' ? $album->coverImage : null,
                    $album->listenUrl !== '' ? $album->listenUrl : null,
                    $album->sortOrder,
                    $album->buttonText !== '' ? $album->buttonText : null,
                ]
            );
        }
    }

    /** @param ArtistStat[] $stats */
    // Replaces the stored stat rows for one artist with the submitted editor content. //
    public function replaceStatsForArtist(int $artistId, array $stats): void
    {
        $this->exec('DELETE FROM artist_stats WHERE artist_id = ?', [$artistId]);

        foreach ($stats as $stat) {
            $this->exec(
                'INSERT INTO artist_stats (artist_id, stat_key, stat_value, stat_label, sort_order)
                 VALUES (?, ?, ?, ?, ?)',
                [
                    $artistId,
                    $stat->statKey,
                    $stat->statValue,
                    $stat->statLabel,
                    $stat->sortOrder,
                ]
            );
        }
    }
}



