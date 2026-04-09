<?php

namespace App\Repositories\Artist;

use App\Framework\BaseRepository;
use App\Models\Public\Dance\ArtistMedia;

final class ArtistMediaRepository extends BaseRepository implements IArtistMediaRepository
{
    // Loads every stored media row for one artist detail page.
    public function findByArtistId(int $artistId): array
    {
        $rows = $this->fetchAll(
            'SELECT *
             FROM artist_media
             WHERE artist_id = ?
             ORDER BY media_type ASC, sort_order ASC, id ASC',
            [$artistId]
        );

        return array_map(
            fn(array $row): ArtistMedia => ArtistMedia::fromRow($row),
            $rows
        );
    }

    /**
     * @param ArtistMedia[] $mediaItems
     */
    // Replaces the stored media rows for one artist with the submitted detail media slots.
    public function replaceForArtist(int $artistId, array $mediaItems): void
    {
        $this->exec('DELETE FROM artist_media WHERE artist_id = ?', [$artistId]);

        foreach ($mediaItems as $mediaItem) {
            $this->exec(
                'INSERT INTO artist_media (artist_id, file_name, media_type, alt_text, sort_order)
                 VALUES (?, ?, ?, ?, ?)',
                [
                    $artistId,
                    $mediaItem->fileName,
                    $mediaItem->mediaType,
                    $mediaItem->altText,
                    $mediaItem->sortOrder,
                ]
            );
        }
    }
}
