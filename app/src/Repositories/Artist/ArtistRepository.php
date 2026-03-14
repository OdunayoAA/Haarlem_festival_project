<?php

namespace App\Repositories\Artist;

use App\Framework\BaseRepository;
use App\Repositories\Artist\IArtistRepository;

class ArtistRepository extends BaseRepository implements IArtistRepository
{
    /**
     * Artists for one event via session_artists JOIN — ONE query.
     * @return array[]
     */
    public function findByEventId(int $eventId): array
    {
        return $this->fetchAll('
            SELECT DISTINCT
                a.id,
                a.name,
                a.type
            FROM artists a
            JOIN session_artists sa ON sa.artist_id = a.id
            JOIN sessions s         ON s.id = sa.session_id
            WHERE s.event_id = ?
            ORDER BY a.name ASC
        ', [$eventId]);
    }

    /**
     * Artists for multiple events — ONE query.
     * Used for Jazz overview cards.
     *
     * @param  int[]           $eventIds
     * @return array<int, array[]> keyed by event_id
     */
    public function findByEventIds(array $eventIds): array
    {
        if (empty($eventIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($eventIds), '?'));

        $rows = $this->fetchAll("
            SELECT DISTINCT
                s.event_id,
                a.id,
                a.name,
                a.type
            FROM artists a
            JOIN session_artists sa ON sa.artist_id = a.id
            JOIN sessions s         ON s.id = sa.session_id
            WHERE s.event_id IN ($placeholders)
            ORDER BY s.event_id ASC, a.name ASC
        ", $eventIds);

        $grouped = [];
        foreach ($rows as $row) {
            $grouped[(int) $row['event_id']][] = $row;
        }

        return $grouped;
    }

    /**
     * Albums for the artist tied to one event — ONE query.
     * Joins artist_albums → artists → session_artists → sessions.
     * Used for Jazz album_highlights section.
     * @return array[]
     */
    public function findAlbumsByEventId(int $eventId): array
    {
        return $this->fetchAll('
            SELECT DISTINCT
                aa.id,
                aa.title,
                aa.release_date,
                aa.description,
                aa.cover_image,
                aa.listen_url,
                aa.button_text,
                a.name AS artist_name
            FROM artist_albums aa
            JOIN artists a          ON a.id  = aa.artist_id
            JOIN session_artists sa ON sa.artist_id = a.id
            JOIN sessions s         ON s.id  = sa.session_id
            WHERE s.event_id = ?
            ORDER BY aa.sort_order ASC
        ', [$eventId]);
    }

    public function create(array $data): int
    {
        $this->exec('
            INSERT INTO artists (name, type) VALUES (?, ?)
        ', [$data['name'], $data['type'] ?? null]);

        return (int) $this->lastInsertId();
    }

    public function attachToSession(int $sessionId, int $artistId): void
    {
        $this->exec('
            INSERT IGNORE INTO session_artists (session_id, artist_id) VALUES (?, ?)
        ', [$sessionId, $artistId]);
    }

    public function detachFromSession(int $sessionId, int $artistId): void
    {
        $this->exec('
            DELETE FROM session_artists WHERE session_id = ? AND artist_id = ?
        ', [$sessionId, $artistId]);
    }
}