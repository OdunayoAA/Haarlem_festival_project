<?php

namespace App\ViewModels\History;

use App\Models\PageSection;

final class HistoryExploreViewModel
{
    public function __construct(
        public readonly string $heading,
        public readonly string $label,
        public readonly string $bodyText,
        public readonly string $btnText,
        public readonly string $btnUrl,
        public readonly string $grid00Image,
        public readonly string $grid00Text,
        public readonly string $grid01Text,
        public readonly string $grid10Text,
        public readonly string $grid11Image,
        public readonly string $grid11Text,
    ) {}

    /** @return string[] */
    public function bodyParagraphs(): array
    {
        return array_filter(
            array_map('trim', explode("\n\n", $this->bodyText)),
            fn(string $p): bool => $p !== ''
        );
    }

    public static function fromSection(PageSection $section): self
    {
        $data = self::decodeContent($section->content);
        $basePath = '/assets/history/';

        return new self(
            heading:    $section->title ?? '',
            label:      $section->labelText ?? 'Explore',
            bodyText:   $data['body_text'] ?? '',
            btnText:    $section->buttonText ?? 'Book your Tickets',
            btnUrl:     $section->buttonUrl ?? '#tickets',
            grid00Image: $basePath . ($data['grid_0_0_image'] ?? ''),
            grid00Text:  $data['grid_0_0_text'] ?? '',
            grid01Text:  $data['grid_0_1_text'] ?? '',
            grid10Text:  $data['grid_1_0_text'] ?? '',
            grid11Image: $basePath . ($data['grid_1_1_image'] ?? ''),
            grid11Text:  $data['grid_1_1_text'] ?? '',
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
