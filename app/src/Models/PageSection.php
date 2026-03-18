<?php

namespace App\Models;

class PageSection
{
    // Database fields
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

    // Enriched data properties (set by PageService::enrichSection)
    // These allow consistent $section->propertyName access throughout views
    public mixed $event = null;
    public mixed $events = null;
    public mixed $detail_hero = null;
    public mixed $videoUrl = null;
    public mixed $sessions = null;
    public mixed $image = null;
    public mixed $images = null;
    public mixed $prices = null;
    public mixed $restaurants = null;
    public mixed $filters = null;
    public mixed $artists = null;
    public mixed $albums = null;
    public mixed $min_price = null;
    public mixed $passes = null;
    public mixed $hero = null;

    public function __construct(
        public ?int $id = null,
        public int $page_id = 0,
        public string $section_type = '',
        public ?string $title = null,
        public ?string $content = null,
        public ?string $image_url = null,
        public ?int $sort_order = 0,
        public ?bool $is_visible = true,
        public ?string $button_text = null,
        public ?string $button_url = null,
        public ?string $subtitle = null,
        public ?string $label_text = null,
        mixed $data = [],
    ) {
        $this->pageId = $this->page_id;
        $this->sectionType = $this->section_type;
        $this->imageUrl = $this->image_url;
        $this->sortOrder = $this->sort_order;
        $this->isVisible = $this->is_visible;
        $this->buttonText = $this->button_text;
        $this->buttonUrl = $this->button_url;
        $this->labelText = $this->label_text;
        $this->subtitleAlias = $this->subtitle;
        $this->data = $data;
    }

    /**
     * Safely enriches the section with typed data.
     * Assigns array values to explicit properties to maintain type safety.
     * Only sets properties that are explicitly defined on this class.
     *
     * @param array<string, mixed> $enrichedData Data from enrichSection methods
     */
    public function enrichWithData(array $enrichedData): void
    {
        // Map array keys to object properties, only if they exist
        $propertyMap = [
            'event' => 'event',
            'events' => 'events',
            'detail_hero' => 'detail_hero',
            'videoUrl' => 'videoUrl',
            'sessions' => 'sessions',
            'image' => 'image',
            'images' => 'images',
            'prices' => 'prices',
            'restaurants' => 'restaurants',
            'filters' => 'filters',
            'artists' => 'artists',
            'albums' => 'albums',
            'min_price' => 'min_price',
            'passes' => 'passes',
            'hero' => 'hero',
        ];

        foreach ($propertyMap as $key => $property) {
            if (array_key_exists($key, $enrichedData)) {
                $this->$property = $enrichedData[$key];
            }
        }
    }

    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            page_id: (int) ($row['page_id'] ?? 0),
            section_type: (string) ($row['section_type'] ?? ''),
            title: $row['title'] ?? null,
            content: $row['content'] ?? null,
            image_url: $row['image_url'] ?? null,
            sort_order: isset($row['sort_order']) ? (int) $row['sort_order'] : 0,
            is_visible: isset($row['is_visible']) ? (bool) $row['is_visible'] : true,
            button_text: $row['button_text'] ?? null,
            button_url: $row['button_url'] ?? null,
            subtitle: $row['subtitle'] ?? null,
            label_text: $row['label_text'] ?? null,
            data: $row['data'] ?? [],
        );
    }
}