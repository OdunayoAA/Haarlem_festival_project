<?php

namespace App\Models;

final class PageSection
{
    public int $pageId;
    public string $sectionType;
    public ?string $imageUrl;
    public mixed $data;

    public function __construct(
        public ?int $id = null,
        public int $page_id = 0,
        public string $section_type = '',
        public ?string $title = null,
        public ?string $content = null,
        public ?string $image_url = null,
        mixed $data = [],
    ) {
        // Legacy aliases used by page/yummy services.
        $this->pageId = $this->page_id;
        $this->sectionType = $this->section_type;
        $this->imageUrl = $this->image_url;
        $this->data = $data;
    }

    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int)$row['id'] : null,
            page_id: (int)($row['page_id'] ?? 0),
            section_type: (string)($row['section_type'] ?? ''),
            title: isset($row['title']) ? (string)$row['title'] : null,
            content: isset($row['content']) ? (string)$row['content'] : null,
            image_url: isset($row['image_url']) ? (string)$row['image_url'] : null,
        );
    }
}
