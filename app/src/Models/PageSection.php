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
        public mixed            $data = [],
    ) {}

    public static function fromRow(array $row): self {
        return new self(
            id:          (int) $row['id'],
            pageId:      (int) $row['page_id'],
            sectionType: $row['section_type'],
            title:       $row['title']     ?? null,
            content:     $row['content']   ?? null,
            imageUrl:    $row['image_url'] ?? null,
        );
    }
}
