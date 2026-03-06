<?php

namespace App\Models;

final class Event
{
    public function __construct(
        public ?int $id = null,
        public int $event_type_id = 0,
        public string $title = '',
        public string $slug = '',
        public ?string $description = null,
        public ?string $hero_image = null,
        public int $created_by = 0,
        public ?string $created_at = null,
    ) {}
}
