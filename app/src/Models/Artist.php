<?php

namespace App\Models;

class Artist
{
    public function __construct(
        public readonly int     $id,
        public readonly string  $name,
        public readonly ?string $type,
        public readonly ?string $slug,
        public readonly ?string $imageUrl,
        public readonly ?string $shortDescription,
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            id:   (int)$row['id'],
            name: (string)$row['name'],
            type: $row['type'] ?? null,
            slug: $row['slug'] ?? null,
            imageUrl: $row['image_url'] ?? null,
            shortDescription: $row['short_description'] ?? null,
        );
    }
}