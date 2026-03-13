<?php

namespace App\Models;

class Artist
{
    public function __construct(
        public readonly int     $id,
        public readonly string  $name,
        public readonly ?string $type,
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            id:   (int)$row['id'],
            name: (string)$row['name'],
            type: $row['type'] ?? null,
        );
    }
}