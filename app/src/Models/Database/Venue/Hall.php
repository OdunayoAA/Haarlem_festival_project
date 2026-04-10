<?php

namespace App\Models\Database\Venue;

final class Hall
{
    public function __construct(
        public ?int $id = null,
        public int $location_id = 0,
        public string $name = '',
        public int $capacity = 0,
    ) {}

    // Maps one hall database row into the typed hall model. //
    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            location_id: (int) ($row['location_id'] ?? 0),
            name: (string) ($row['name'] ?? ''),
            capacity: (int) ($row['capacity'] ?? 0),
        );
    }
}
