<?php

namespace App\Models;

final class CmsPage
{
    public function __construct(
        public ?int $id = null,
        public string $slug = '',
        public string $display_name = '',
        public string $event_name = 'homepage',
        public string $publication_status = 'draft',
        public ?string $published_at = null,
        public ?int $updated_by_user_id = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
    ) {}
}