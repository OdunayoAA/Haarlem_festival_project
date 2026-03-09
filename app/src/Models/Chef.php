<?php

namespace App\Models;

final class Chef
{
    public function __construct(
        public ?int $id = null,
        public string $name = '',
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int)$row['id'] : null,
            name: (string)($row['name'] ?? ''),
        );
    }
}
