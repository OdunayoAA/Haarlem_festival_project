<?php

namespace App\ViewModels\History;

use App\Models\PageSection;

final class HistoryHeroBannerViewModel
{
    public function __construct(
        public readonly string $heroTextTop,
        public readonly string $heroTextMiddle,
        public readonly string $heroTextBottom,
        public readonly string $bgImage,
        public readonly string $sphereImage,
        public readonly string $sphereCaption,
        public readonly string $btnText,
        public readonly string $btnUrl,
    ) {}

    public static function fromSection(PageSection $section): self
    {
        $data = self::decodeContent($section->content);
        $basePath = '/assets/history/';

        return new self(
            heroTextTop:    $data['hero_text_top'] ?? 'THE',
            heroTextMiddle: $data['hero_text_middle'] ?? 'History',
            heroTextBottom: $data['hero_text_bottom'] ?? 'OF HAARLEM',
            bgImage:        $basePath . ($section->imageUrl ?? 'Hero_Section_History_Landing_Page.jpg'),
            sphereImage:    $basePath . ($data['sphere_image'] ?? 'Hero_Image_History_Landing_Pages.jpg'),
            sphereCaption:  $data['sphere_caption'] ?? '',
            btnText:        $section->buttonText ?? 'Explore Historic Venues',
            btnUrl:         $section->buttonUrl ?? '#locations',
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
