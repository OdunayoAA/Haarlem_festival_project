<?php

namespace App\Models;

final class Page
{
    public function __construct(
        public ?int $id = null,
        public ?int $event_id = null,
        public ?int $event_type_id = null,
        public ?string $title = null,
        public ?string $slug = null,
        public int $created_by = 0,
    ) {}
}
