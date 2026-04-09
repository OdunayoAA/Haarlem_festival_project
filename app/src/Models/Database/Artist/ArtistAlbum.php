<?php

namespace App\Models\Database\Artist;

final class ArtistAlbum
{
    public function __construct(
        public readonly int $id,
        public readonly int $artistId,
        public readonly string $title,
        public readonly ?string $releaseDate,
        public readonly ?string $description,
        public readonly ?string $coverImage,
        public readonly ?string $listenUrl,
        public readonly int $sortOrder,
        public readonly ?string $buttonText,
        public readonly ?string $artistName,
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            artistId: (int) $row['artist_id'],
            title: (string) $row['title'],
            releaseDate: $row['release_date'] ?? null,
            description: $row['description'] ?? null,
            coverImage: $row['cover_image'] ?? null,
            listenUrl: $row['listen_url'] ?? null,
            sortOrder: isset($row['sort_order']) ? (int) $row['sort_order'] : 0,
            buttonText: $row['button_text'] ?? null,
            artistName: $row['artist_name'] ?? null,
        );
    }
}