<?php

namespace App\Models;

class PageSection
{
    public function __construct(
        public readonly int $id,
        public readonly int $pageId,
        public readonly string $sectionType,
        public readonly ?string $title,
        public readonly ?string $content,
        public readonly ?string $imageUrl,
        public readonly int $sortOrder,
        public readonly bool $isVisible,
        public readonly ?string $buttonText,
        public readonly ?string $buttonUrl,
        public readonly ?string $subtitle,
        public readonly ?string $labelText,
        public mixed $data = [],
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            id:          (int) $row['id'],
            pageId:      (int) $row['page_id'],
            sectionType: $row['section_type'],
            title:       $row['title'] ?? null,
            content:     $row['content'] ?? null,
            imageUrl:    $row['image_url'] ?? null,
            sortOrder:   isset($row['sort_order']) ? (int) $row['sort_order'] : 0,
            isVisible:   isset($row['is_visible']) ? (bool) $row['is_visible'] : true,
            buttonText:  $row['button_text'] ?? null,
            buttonUrl:   $row['button_url'] ?? null,
            subtitle:  $row['subtitle'] ?? null,
            labelText:   $row['label_text'] ?? null,
        );
    }
}