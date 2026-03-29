<?php

namespace App\ViewModels\History;

use App\Models\PageSection;

final class HistoryDetailLocationViewModel
{
    public function __construct(
        public readonly string $title,
        public readonly string $body,
        public readonly float  $lat,
        public readonly float  $lng,
        public readonly int    $zoom,
    ) {}

    /** @return string[] */
    public function bodyLines(): array
    {
        return array_filter(
            array_map('trim', explode("\n", $this->body)),
            fn(string $line): bool => $line !== ''
        );
    }

    public static function fromSection(PageSection $section): self
    {
        $data = self::decodeContent($section->content);

        return new self(
            title: $section->title ?? '',
            body:  $data['body'] ?? '',
            lat:   (float) ($data['lat'] ?? 52.3814),
            lng:   (float) ($data['lng'] ?? 4.6368),
            zoom:  (int) ($data['zoom'] ?? 19),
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
