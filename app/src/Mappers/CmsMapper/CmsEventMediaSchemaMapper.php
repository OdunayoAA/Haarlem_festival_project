<?php

namespace App\Mappers\CmsMapper;

use App\Enum\EventType;
use App\Models\Cms\CmsEventMediaSlotDefinition;

final class CmsEventMediaSchemaMapper
{
    /**
     * @return CmsEventMediaSlotDefinition[]
     */
    // Maps one event type onto the detail-page image slots owned by the event CMS.
    public function mapForEventTypeId(?int $eventTypeId): array
    {
        $eventType = $eventTypeId !== null ? EventType::fromId($eventTypeId) : null;

        return match ($eventType) {
            EventType::Jazz => [
                new CmsEventMediaSlotDefinition('detail_hero', 'Detail Hero Image', 'Used by the Jazz detail hero banner.'),
                new CmsEventMediaSlotDefinition('gallery_1', 'Gallery Image 1', 'Used in the Jazz photo gallery.'),
                new CmsEventMediaSlotDefinition('gallery_2', 'Gallery Image 2', 'Used in the Jazz photo gallery.'),
                new CmsEventMediaSlotDefinition('gallery_3', 'Gallery Image 3', 'Used in the Jazz photo gallery.'),
            ],
            EventType::Yummy => [
                new CmsEventMediaSlotDefinition('hero_section_bg', 'Hero Image', 'Used by the Yummy detail hero image.'),
                new CmsEventMediaSlotDefinition('sessions_timing_image', 'Sessions Image', 'Used beside the sessions and timing block.'),
                new CmsEventMediaSlotDefinition('pricing_section_img_1', 'Pricing Image 1', 'Used in the Yummy pricing collage.'),
                new CmsEventMediaSlotDefinition('pricing_section_img_2', 'Pricing Image 2', 'Used in the Yummy pricing collage.'),
                new CmsEventMediaSlotDefinition('pricing_section_img_3', 'Pricing Image 3', 'Used in the Yummy pricing collage.'),
                new CmsEventMediaSlotDefinition('restaurant_entrance', 'Gallery Image 1', 'Used in the Yummy gallery section.'),
                new CmsEventMediaSlotDefinition('interior_seating_area', 'Gallery Image 2', 'Used in the Yummy gallery section.'),
                new CmsEventMediaSlotDefinition('dish', 'Gallery Image 3', 'Used in the Yummy gallery section.'),
                new CmsEventMediaSlotDefinition('decoration', 'Gallery Image 4', 'Used in the Yummy gallery section.'),
            ],
            default => [],
        };
    }

    /**
     * @return CmsEventMediaSlotDefinition[]
     */
    // Maps the fixed dance artist detail media slots used by the existing public artist template.
    public function mapForDanceArtistDetail(): array
    {
        return [
            new CmsEventMediaSlotDefinition('hero', 'Artist Hero Image', 'Used by the main dance artist hero image.'),
            new CmsEventMediaSlotDefinition('top_song_1', 'Top Song Cover 1', 'Used in the left hero collage.'),
            new CmsEventMediaSlotDefinition('top_song_2', 'Top Song Cover 2', 'Used in the left hero collage.'),
            new CmsEventMediaSlotDefinition('top_song_3', 'Top Song Cover 3', 'Used in the left hero collage.'),
            new CmsEventMediaSlotDefinition('top_album_1', 'Top Album Cover 1', 'Used in the right hero collage.'),
            new CmsEventMediaSlotDefinition('top_album_2', 'Top Album Cover 2', 'Used in the right hero collage.'),
            new CmsEventMediaSlotDefinition('top_album_3', 'Top Album Cover 3', 'Used in the right hero collage.'),
            new CmsEventMediaSlotDefinition('career_bg', 'Career Background Image', 'Used behind the artist career stats.'),
            new CmsEventMediaSlotDefinition('career_image', 'Career Portrait Image', 'Used inside the career highlight section.'),
            new CmsEventMediaSlotDefinition('gallery_1', 'Gallery Image 1', 'Used in the dance artist gallery.'),
            new CmsEventMediaSlotDefinition('gallery_2', 'Gallery Image 2', 'Used in the dance artist gallery.'),
            new CmsEventMediaSlotDefinition('gallery_3', 'Gallery Image 3', 'Used in the dance artist gallery.'),
            new CmsEventMediaSlotDefinition('gallery_4', 'Gallery Image 4', 'Used in the dance artist gallery.'),
            new CmsEventMediaSlotDefinition('gallery_5', 'Gallery Image 5', 'Used in the dance artist gallery.'),
            new CmsEventMediaSlotDefinition('gallery_6', 'Gallery Image 6', 'Used in the dance artist gallery.'),
        ];
    }

    // Resolves the public preview path used by the event CMS media slots.
    public function resolvePreviewPath(?int $eventTypeId, string $imageType, string $storedValue): string
    {
        $value = trim($storedValue);

        if ($value === '') {
            return '';
        }

        if ($this->isRenderablePath($value)) {
            return $value;
        }

        $eventType = $eventTypeId !== null ? EventType::fromId($eventTypeId) : null;

        return match ($eventType) {
            EventType::Jazz => $this->resolveJazzPreviewPath($imageType, $value),
            EventType::Yummy => '/assets/yummy/' . ltrim($value, '/'),
            default => '/uploads/' . ltrim($value, '/'),
        };
    }

    // Resolves one stored Jazz image filename into the public preview path.
    private function resolveJazzPreviewPath(string $imageType, string $value): string
    {
        $basePath = str_starts_with($imageType, 'gallery_')
            ? '/assets/jazz/events/gallery/'
            : '/assets/jazz/events/';

        return $basePath . ltrim($value, '/');
    }

    // Tells the CMS whether one stored media path is already renderable as-is.
    private function isRenderablePath(string $value): bool
    {
        return str_starts_with($value, '/')
            || str_starts_with($value, 'http://')
            || str_starts_with($value, 'https://')
            || str_starts_with($value, '//')
            || str_starts_with($value, 'data:');
    }
}
