<?php

namespace App\Models;

class PageSection {
    public function __construct(
        public readonly int     $id,
        public readonly int     $pageId,
        public readonly string  $sectionType,
        public readonly ?string $title,
        public readonly ?string $content,
        public readonly ?string $imageUrl,
        public array            $data = []  // enriched by service
    ) {}
}