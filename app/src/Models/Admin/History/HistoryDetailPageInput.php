<?php

namespace App\Models\Admin\History;

final class HistoryDetailPageInput
{
    public function __construct(
        public readonly string $heroTitle,
        public readonly string $heroLineOne,
        public readonly string $heroLineTwo,
        public readonly string $heroImageUrl,
        public readonly mixed $heroImageUpload,
        public readonly string $heroButtonText,
        public readonly string $heroButtonUrl,
        public readonly string $exploreTitle,
        public readonly string $exploreBadge,
        public readonly string $exploreImageUrl,
        public readonly mixed $exploreImageUpload,
        public readonly string $exploreImageCaption,
        public readonly string $exploreBody,
        public readonly string $significanceTitle,
        public readonly string $significanceImageUrl,
        public readonly mixed $significanceImageUpload,
        public readonly string $significanceImageCaption,
        public readonly string $significanceBody,
        public readonly string $relevanceTitle,
        public readonly string $relevanceImageUrl,
        public readonly mixed $relevanceImageUpload,
        public readonly string $relevanceImageCaption,
        public readonly string $relevanceBody,
        public readonly string $locationTitle,
        public readonly string $locationBody,
        public readonly string $locationLat,
        public readonly string $locationLng,
        public readonly string $locationZoom,
    ) {}
}
