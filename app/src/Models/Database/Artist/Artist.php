<?php

namespace App\Models\Database\Artist;

final class Artist
{
    public function __construct(
        public ?int $id = null,
        public string $name = '',
        public ?string $type = null,
        public ?string $slug = null,
        public ?string $imageUrl = null,
        public ?string $shortDescription = null,
    ) {}

    // Maps one artist row from the shared DB into the typed artist model. //
    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            name: (string) ($row['name'] ?? ''),
            type: isset($row['type']) ? (string) $row['type'] : null,
            slug: isset($row['slug']) ? (string) $row['slug'] : null,
            imageUrl: isset($row['image_url']) ? (string) $row['image_url'] : null,
            shortDescription: isset($row['short_description']) ? (string) $row['short_description'] : null,
        );
    }
}
