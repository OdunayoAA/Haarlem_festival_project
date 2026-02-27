<?php

namespace App\Models;

final class CmsMedia
{
    public function __construct(
        public ?int $id = null,
        public string $file_path = '',
        public string $mime_type = '',
        public ?string $alt_text = null,
        public ?int $width_px = null,
        public ?int $height_px = null,
        public ?int $file_size_bytes = null,
        public ?string $created_at = null,
    ) {}
}
