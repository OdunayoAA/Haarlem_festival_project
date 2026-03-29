<?php

namespace App\ViewModels\Admin\Events;

final class EventPassViewModel
{
    public function __construct(
        public readonly string $id,
        public readonly string $title,
        public readonly string $subtitle,
        public readonly string $description,
        public readonly string $price,
        public readonly string $badgeText,
        public readonly string $disclaimer,
        public readonly string $imageUrl,
        public readonly string $imagePreviewUrl,
        public readonly string $buttonText,
        public readonly string $buttonUrl,
        public readonly string $sortOrder,
        public readonly string $titleError,
        public readonly string $priceError,
        public readonly string $imageError,
        public readonly string $buttonUrlError,
        public readonly string $sortOrderError,
    ) {}
}
