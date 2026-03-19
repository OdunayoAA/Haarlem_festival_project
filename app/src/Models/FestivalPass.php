<?php

namespace App\Models;

class FestivalPass
{
    public int $id;
    public string $title;
    public ?string $subtitle;
    public ?string $description;
    public float $price;
    public ?string $badgeText;
    public ?string $disclaimer;
    public ?string $imageUrl;
    public ?string $buttonText;
    public ?string $buttonUrl;
    public int $sortOrder;
    public bool $isVisible;

    public function __construct(
        int $id,
        string $title,
        ?string $subtitle,
        ?string $description,
        float $price,
        ?string $badgeText,
        ?string $disclaimer,
        ?string $imageUrl,
        ?string $buttonText,
        ?string $buttonUrl,
        int $sortOrder,
        bool $isVisible
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->subtitle = $subtitle;
        $this->description = $description;
        $this->price = $price;
        $this->badgeText = $badgeText;
        $this->disclaimer = $disclaimer;
        $this->imageUrl = $imageUrl;
        $this->buttonText = $buttonText;
        $this->buttonUrl = $buttonUrl;
        $this->sortOrder = $sortOrder;
        $this->isVisible = $isVisible;
    }

    public static function fromArray(array $row): self
    {
        return new self(
            (int) ($row['id'] ?? 0),
            (string) ($row['title'] ?? ''),
            $row['subtitle'] ?? null,
            $row['description'] ?? null,
            (float) ($row['price'] ?? 0),
            $row['badge_text'] ?? null,
            $row['disclaimer'] ?? null,
            $row['image_url'] ?? null,
            $row['button_text'] ?? null,
            $row['button_url'] ?? null,
            (int) ($row['sort_order'] ?? 0),
            (bool) ($row['is_visible'] ?? false)
        );
    }
}