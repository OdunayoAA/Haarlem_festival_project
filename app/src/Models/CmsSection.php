<?php

namespace App\Models;

final class CmsSection
{
    public function __construct(
        public ?int $id = null,
        public int $page_id = 0,
        public string $section_key = '',
        public ?string $section_title = null,
        public int $display_order = 1,
        public bool $is_enabled = true,
        public ?string $created_at = null,
        public ?string $updated_at = null,
    ) {}
}
