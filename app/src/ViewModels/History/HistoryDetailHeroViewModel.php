<?php

namespace App\ViewModels\History;

use App\Models\PageSection;

final class HistoryDetailHeroViewModel
{
    public function __construct(
        public readonly string $titleLine1,
        public readonly string $titleLine2,
        public readonly string $bgImage,
        public readonly string $btnText,
        public readonly string $btnUrl,
    ) {}

    public static function fromSection(PageSection $section): self
    {
        $data = self::decodeContent($section->content);
        $basePath = '/assets/history/';

        return new self(
            titleLine1: $data['title_line1'] ?? '',
            titleLine2: $data['title_line2'] ?? '',
            bgImage:    $basePath . ($section->imageUrl ?? ''),
            btnText:    $section->buttonText ?? 'Book a Tour',
            btnUrl:     $section->buttonUrl ?? '/history#tickets',
        );
    }

    private static function decodeContent(?string $content): array
    {
        $text = trim((string) $content);
        if ($text === '' || !str_starts_with($text, '{')) {
            return [];
        }
        $decoded = json_decode($text, true);
        return is_array($decoded) ? $decoded : [];
    }
}
