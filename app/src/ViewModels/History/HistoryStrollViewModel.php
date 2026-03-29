<?php

namespace App\ViewModels\History;

use App\Models\PageSection;

final class HistoryStrollViewModel
{
    public function __construct(
        public readonly string $heading,
        public readonly string $subtitle,
    ) {}

    public static function fromSection(PageSection $section): self
    {
        $data = self::decodeContent($section->content);

        return new self(
            heading:  $section->title ?? 'A Stroll through History',
            subtitle: $data['subtitle'] ?? '',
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
