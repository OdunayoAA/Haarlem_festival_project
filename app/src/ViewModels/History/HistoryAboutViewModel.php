<?php

namespace App\ViewModels\History;

use App\Models\PageSection;

final class HistoryAboutViewModel
{
    public function __construct(
        public readonly string $cardImage,
        public readonly string $cardBulletText,
        public readonly string $cardHeading,
        public readonly string $aboutBody,
        public readonly string $heading,
        public readonly string $label,
    ) {}

    public static function fromSection(PageSection $section): self
    {
        $data = self::decodeContent($section->content);
        $basePath = '/assets/history/';

        return new self(
            cardImage:      $basePath . ($data['card_image'] ?? ''),
            cardBulletText: $data['card_bullet_text'] ?? '',
            cardHeading:    $data['card_heading'] ?? '',
            aboutBody:      $data['about_body'] ?? '',
            heading:        $section->title ?? '',
            label:          $section->labelText ?? 'About',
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
