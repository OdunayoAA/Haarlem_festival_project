<?php

namespace App\Models\Database\Content;

class PageSection
{
    // Database fields //
    public int $pageId;
    public string $sectionType;
    public ?string $imageUrl;
    public ?int $sortOrder;
    public ?string $buttonText;
    public ?string $buttonUrl;
    public ?string $labelText;
    public ?string $subtitleAlias;
    public mixed $data;

    // Enriched data properties used by shared section partials //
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
    public int $dayCount = 0;
    public int $eventTypeCount = 0;
    public int $venueCount = 0;
    public mixed $locations = null;
    public mixed $pricesBySessionId = null;
    public mixed $displayAlbums = null;
    public ?string $emptyText = null;
    public ?string $titleText = null;
    public mixed $filterLabels = null;
    public mixed $displayCards = null;
    public ?string $backgroundImageUrl = null;
    public mixed $labels = null;
    public mixed $displaySessions = null;
    public ?string $resolvedTitle = null;
    public ?string $resolvedContent = null;
    public ?string $playableVideoUrl = null;
    public ?string $videoMimeType = null;
    public bool $hasPlayableVideo = false;
    public ?int $eventId = null;
    public ?string $returnTo = null;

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
        $this->buttonText = $this->button_text;
        $this->buttonUrl = $this->button_url;
        $this->labelText = $this->label_text;
        $this->subtitleAlias = $this->subtitle;
        $this->data = $data;
    }

    // This maps explicit enriched keys onto the page section instance. //
    public function enrichWithData(array $enrichedData): void
    {
        $propertyMap = [
            'event' => 'event',
            'events' => 'events',
            'detail_hero' => 'detail_hero',
            'videoUrl' => 'videoUrl',
            'sessions' => 'sessions',
            'image' => 'image',
            'images' => 'images',
            'prices' => 'prices',
            'pricesBySessionId' => 'pricesBySessionId',
            'displayAlbums' => 'displayAlbums',
            'emptyText' => 'emptyText',
            'titleText' => 'titleText',
            'filterLabels' => 'filterLabels',
            'displayCards' => 'displayCards',
            'backgroundImageUrl' => 'backgroundImageUrl',
            'labels' => 'labels',
            'displaySessions' => 'displaySessions',
            'resolvedTitle' => 'resolvedTitle',
            'resolvedContent' => 'resolvedContent',
            'playableVideoUrl' => 'playableVideoUrl',
            'videoMimeType' => 'videoMimeType',
            'hasPlayableVideo' => 'hasPlayableVideo',
            'eventId' => 'eventId',
            'returnTo' => 'returnTo',
            'restaurants' => 'restaurants',
            'filters' => 'filters',
            'artists' => 'artists',
            'albums' => 'albums',
            'min_price' => 'min_price',
            'passes' => 'passes',
            'hero' => 'hero',
            'dayCount' => 'dayCount',
            'eventTypeCount' => 'eventTypeCount',
            'venueCount' => 'venueCount',
            'locations' => 'locations',
        ];

        foreach ($propertyMap as $key => $property) {
            if (array_key_exists($key, $enrichedData)) {
                $this->$property = $enrichedData[$key];
            }
        }
    }

    // This maps one typed section data model onto the page section instance. //
    public function enrichWithDataModel(object $dataModel): void
    {
        foreach (get_object_vars($dataModel) as $property => $value) {
            if (property_exists($this, $property)) {
                $this->$property = $value;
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
