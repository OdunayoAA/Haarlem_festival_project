<?php

namespace App\Models\Database\Venue;

final class Cuisine
{
    public function __construct(
        public ?int $id = null,
        public string $name = '',
    ) {}

    // Maps one cuisine database row into the typed cuisine model. //
    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            name: (string) ($row['name'] ?? ''),
        );
    }
}
