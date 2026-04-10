<?php

namespace App\ViewModels\History;

use App\Models\Database\Content\PageSection;
use App\Services\Admin\Support\PublicAssetPath;

// ViewModel for the reusable history detail section partial. //
// Used by history_detail_explore, history_detail_relevance, and history_detail_significance. //
final class HistoryDetailSectionViewModel
{
    public function __construct(
        public readonly string  $image,
        public readonly string  $imageCaption,
        public readonly string  $title,
        public readonly ?string $badge,
        public readonly bool    $hasBorder,
        public readonly string  $body,
    ) {}

    // Builds the detail section ViewModel from one CMS page section. //
    public static function fromSection(PageSection $section, bool $hasBorder = false): self
    {
        $badge = trim((string) ($section->label_text ?? ''));

        return new self(
            image:        PublicAssetPath::resolve((string) ($section->image_url ?? '')),
            imageCaption: trim((string) ($section->subtitle ?? '')),
            title:        trim((string) ($section->title ?? '')),
            badge:        $badge !== '' ? $badge : null,
            hasBorder:    $hasBorder,
            body:         trim((string) ($section->content ?? '')),
        );
    }

    /** @return string[] */
    // Returns the body text split into non-empty paragraphs for rendering. //
    public function bodyParagraphs(): array
    {
        if ($this->body === '') {
            return [];
        }

        return array_values(
            array_filter(
                array_map('trim', explode("\n", $this->body)),
                static fn(string $p): bool => $p !== ''
            )
        );
    }

    // Decodes the optional detail content payload when it is stored as JSON. //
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
