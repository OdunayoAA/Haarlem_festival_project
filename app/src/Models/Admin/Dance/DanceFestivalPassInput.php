<?php

namespace App\Models\Admin\Dance;

final class DanceFestivalPassInput
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $subtitle,
        public readonly string $price,
        public readonly string $badgeText,
        public readonly string $disclaimer,
        public readonly string $imageUrl,
        public readonly mixed $imageUpload,
        public readonly string $buttonText,
        public readonly int $sortOrder,
    ) {}
}
