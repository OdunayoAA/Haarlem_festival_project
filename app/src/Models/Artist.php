<?php

namespace App\Models;

final class Artist
{
    public function __construct(
        public ?int $id = null,
        public string $name = '',
        public ?string $slug = null,
        public ?string $type = null,
        public ?string $image_url = null,
        public ?string $style = null,
        public ?string $short_description = null,
    ) {}
}
