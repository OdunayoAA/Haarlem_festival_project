<?php

namespace App\Models;

final class PageSection
{
    public function __construct(
        public ?int $id = null,
        public int $page_id = 0,
        public string $section_type = '',
        public ?string $title = null,
        public ?string $content = null,
        public ?string $image_url = null,
    ) {}
}
