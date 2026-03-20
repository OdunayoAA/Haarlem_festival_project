<?php

namespace App\Repositories\Artist;

use App\Framework\BaseRepository;
use App\Models\Dance\ArtistMedia;

final class ArtistMediaRepository extends BaseRepository{
    public function findByArtistId(int $artistId): array{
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
}