<?php

namespace App\Models\Public\Yummy;

class YummyRestaurant
{
    public function __construct(
        public readonly int    $id,
        public readonly string $title,
        public readonly string $slug,
        public readonly ?string $description,
        public readonly string $heroImage,
        public readonly string $cardImage,
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            id:          (int) ($row['id'] ?? 0),
            title:       (string) ($row['title'] ?? ''),
            slug:        (string) ($row['slug'] ?? ''),
            description: $row['description'] ?? null,
            heroImage:   (string) ($row['hero_image'] ?? ''),
            cardImage:   (string) ($row['card_image'] ?? ''),
        );
    }
}
