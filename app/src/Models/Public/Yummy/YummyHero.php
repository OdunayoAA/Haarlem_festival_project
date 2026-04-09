<?php

namespace App\Models\Public\Yummy;

class YummyHero
{
    public function __construct(
        public readonly string $title,
        public readonly string $heroImage,
        public readonly string $address,
        public readonly string $city,
        public readonly int    $sessionCount,
        public readonly string $cuisines,
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            title:        (string) ($row['title'] ?? ''),
            heroImage:    (string) ($row['hero_image'] ?? ''),
            address:      (string) ($row['address'] ?? ''),
            city:         (string) ($row['city'] ?? ''),
            sessionCount: (int) ($row['session_count'] ?? 0),
            cuisines:     (string) ($row['cuisines'] ?? ''),
        );
    }
}
