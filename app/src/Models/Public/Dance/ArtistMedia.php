<?php

namespace App\Models\Public\Dance;

final class ArtistMedia
{
    public function __construct(
        public readonly int $id,
        public readonly int $artistId,
        public readonly string $fileName,
        public readonly string $mediaType,
        public readonly ?string $altText,
        public readonly int $sortOrder,
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            id: (int)($row['id'] ?? 0),
            artistId: (int)($row['artist_id'] ?? 0),
            fileName: (string)($row['file_name'] ?? ''),
            mediaType: (string)($row['media_type'] ?? ''),
            altText: $row['alt_text'] ?? null,
            sortOrder: (int)($row['sort_order'] ?? 0),
        );
    }
}