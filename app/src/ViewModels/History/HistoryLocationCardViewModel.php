<?php

namespace App\ViewModels\History;

final class HistoryLocationCardViewModel
{
    public function __construct(
        public readonly string $image,
        public readonly string $title,
        public readonly string $subtitle,
        public readonly string $address,
        public readonly string $slug,
        public readonly float  $lat,
        public readonly float  $lng,
        public readonly bool   $hasDetail,
        public readonly string $viewUrl,
    ) {}

    public static function fromArray(array $loc, string $basePath = '/assets/history/'): self
    {
        $slug = $loc['slug'] ?? '';
        $hasDetail = !empty($loc['has_detail']);

        return new self(
            image:     $basePath . ($loc['image'] ?? ''),
            title:     $loc['title'] ?? '',
            subtitle:  $loc['subtitle'] ?? '',
            address:   $loc['address'] ?? '',
            slug:      $slug,
            lat:       (float) ($loc['lat'] ?? 52.3814),
            lng:       (float) ($loc['lng'] ?? 4.6368),
            hasDetail: $hasDetail,
            viewUrl:   $hasDetail ? '/history/' . $slug : '/under-construction',
        );
    }
}
