<?php

namespace App\Models\Database\Commerce;

final class TicketType
{
    public function __construct(
        public ?int $id = null,
        public string $name = '',
        public bool $is_all_access = false,
    ) {}

    // Maps one ticket-type row from the shared DB into the typed model. //
    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            name: (string) ($row['name'] ?? ''),
            is_all_access: (bool) ($row['is_all_access'] ?? false),
        );
    }
}
