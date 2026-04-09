<?php

namespace App\Models\Public\Dance;

final class ArtistStat
{
    public function __construct(
        public readonly int $id,
        public readonly int $artistId,
        public readonly string $statKey,
        public readonly string $statValue,
        public readonly string $statLabel,
        public readonly int $sortOrder,
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            artistId: (int) $row['artist_id'],
            statKey: (string) $row['stat_key'],
            statValue: (string) $row['stat_value'],
            statLabel: (string) $row['stat_label'],
            sortOrder: (int) ($row['sort_order'] ?? 0),
        );
    }
}