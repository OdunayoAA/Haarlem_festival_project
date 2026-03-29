<?php

namespace App\Models;

final class EventType
{
    public function __construct(
        public ?int    $id = null,
        public string  $name = '',
        public ?string $color = null,
        public ?string $icon = null,
        public ?string $slug = null,
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            id:    isset($row['id']) ? (int) $row['id'] : null,
            name:  (string) ($row['name'] ?? ''),
            color: $row['color'] ?? null,
            icon:  $row['icon'] ?? null,
            slug:  $row['slug'] ?? null,
        );
    }
}