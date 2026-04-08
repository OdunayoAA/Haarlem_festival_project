<?php

namespace App\ViewModels\Home;

use App\Models\PageSection;
use App\Services\Cms\SectionForm\CmsSectionUploadMapper;

/**
 * ViewModel for the homepage hero banner section.
 */
final class HomeHeroViewModel
{
    public function __construct(
        public readonly string $eyebrow,
        public readonly string $wordmark,
        public readonly string $heroLead,
        public readonly string $heroTail,
        public readonly string $ribbonText,
        public readonly string $imageAlt,
        public readonly string $imagePath,
    ) {}

    /**
     * Builds the hero ViewModel from one CMS page section.
     */
    public static function fromSection(PageSection $section): self
    {
        $payload    = self::decodePayload($section->content);
        $wordmark   = self::text($payload, 'wordmark');

        return new self(
            eyebrow:    self::text($payload, 'eyebrow'),
            wordmark:   $wordmark,
            heroLead:   $wordmark !== '' ? mb_substr($wordmark, 0, 3) : '',
            heroTail:   $wordmark !== '' ? mb_substr($wordmark, 3) : '',
            ribbonText: self::text($payload, 'ribbonText'),
            imageAlt:   self::text($payload, 'imageAlt'),
            imagePath:  (new CmsSectionUploadMapper())->resolvePublicImagePath((string) ($section->image_url ?? '')),
        );
    }

    private static function decodePayload(?string $content): array
    {
        $text = trim((string) $content);
        if ($text === '' || !str_starts_with($text, '{')) {
            return [];
        }
        $decoded = json_decode($text, true);
        return is_array($decoded) ? $decoded : [];
    }

    private static function text(array $payload, string $key): string
    {
        return is_string($payload[$key] ?? null) ? trim((string) $payload[$key]) : '';
    }
}
