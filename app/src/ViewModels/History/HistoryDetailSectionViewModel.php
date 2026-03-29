<?php

namespace App\ViewModels\History;

use App\Models\PageSection;

final class HistoryDetailSectionViewModel
{
    public function __construct(
        public readonly string  $title,
        public readonly string  $image,
        public readonly string  $imageCaption,
        public readonly string  $body,
        public readonly ?string $badge,
        public readonly bool    $hasBorder,
    ) {}

    /** @return string[] */
    public function bodyParagraphs(): array
    {
        return array_filter(
            array_map('trim', explode("\n\n", $this->body)),
            fn(string $p): bool => $p !== ''
        );
    }

    public static function fromSection(PageSection $section, bool $hasBorder = false): self
    {
        $data = self::decodeContent($section->content);
        $basePath = '/assets/history/';

        return new self(
            title:        $section->title ?? '',
            image:        $basePath . ($data['image'] ?? ''),
            imageCaption: $data['image_caption'] ?? '',
            body:         $data['body'] ?? '',
            badge:        ($section->labelText ?? '') !== '' ? $section->labelText : null,
            hasBorder:    $hasBorder,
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
