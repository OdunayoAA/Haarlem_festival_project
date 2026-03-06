<?php

namespace App\Models;

final class Image
{
    public function __construct(
        public ?int $id = null,
        public ?int $event_id = null,
        public string $file_name = '',
        public string $image_type = '',
    ) {}
}
