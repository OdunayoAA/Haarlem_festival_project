<?php

namespace App\Models;

final class PageSection
{
    public int $pageId;
    public string $sectionType;
    public ?string $imageUrl;
    public ?int $sortOrder;
    public ?bool $isVisible;
    public ?string $buttonText;
    public ?string $buttonUrl;
    public ?string $labelText;
    public ?string $subtitleAlias;
    public mixed $data;

    public function __construct(
        public ?int $id = null,
        public int $page_id = 0,
        public string $section_type = '',
        public ?string $title = null,
        public ?string $content = null,
        public ?string $image_url = null,
        public ?int $sort_order = null,
        public ?bool $is_visible = null,
        public ?string $button_text = null,
        public ?string $button_url = null,
        public ?string $subtitle = null,
        public ?string $label_text = null,
        mixed $data = [],
    ) {
        // camelCase aliases for legacy consumers
        $this->pageId       = $this->page_id;
        $this->sectionType  = $this->section_type;
        $this->imageUrl     = $this->image_url;
        $this->sortOrder    = $this->sort_order;
        $this->isVisible    = $this->is_visible;
        $this->buttonText   = $this->button_text;
        $this->buttonUrl    = $this->button_url;
        $this->labelText    = $this->label_text;
        $this->subtitleAlias = $this->subtitle;
        $this->data         = $data;
    }

    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int)$row['id'] : null,
            page_id: (int)($row['page_id'] ?? 0),
            section_type: (string)($row['section_type'] ?? ''),
            title: $row['title'] ?? null,
            content: $row['content'] ?? null,
            image_url: $row['image_url'] ?? null,
            sort_order: isset($row['sort_order']) ? (int)$row['sort_order'] : null,
            is_visible: isset($row['is_visible']) ? (bool)$row['is_visible'] : null,
            button_text: $row['button_text'] ?? null,
            button_url: $row['button_url'] ?? null,
            subtitle: $row['subtitle'] ?? null,
            label_text: $row['label_text'] ?? null,
            data: $row['data'] ?? [],
        );
    }
}
