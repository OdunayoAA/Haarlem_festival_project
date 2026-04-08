<?php

namespace App\Services\Cms\Page;

use App\Models\PageSection;

final class CmsDetailPageDefaults implements ICmsDetailPageDefaults
{
    /**
     * @return PageSection[]
     */
    // Builds the default section set for one supported detail-page definition. //
    public function build(string $pageDefinitionCode, int $pageId = 0): array
    {
        return match (trim($pageDefinitionCode)) {
            'detail-jazz-event' => $this->jazzSections($pageId),
            'detail-yummy-event' => $this->yummySections($pageId),
            'detail-dance-artist' => $this->danceSections($pageId),
            'detail-history-event' => $this->historySections($pageId),
            'detail-stories-event' => $this->storySections($pageId),
            default => [],
        };
    }

    // Checks whether the selected page definition owns code-backed detail defaults. //
    public function supports(string $pageDefinitionCode): bool
    {
        return $this->build($pageDefinitionCode) !== [];
    }

    /**
     * @return PageSection[]
     */
    // Builds the Jazz detail-page sections owned by the shared CMS defaults. //
    private function jazzSections(int $pageId): array
    {
        return [
            $this->section($pageId, 'event_hero', 1),
            $this->section($pageId, 'event_meta', 2),
            $this->section($pageId, 'event_description', 3, 'About the event'),
            $this->section($pageId, 'albums_highlights', 4, 'Albums highlights'),
            $this->section($pageId, 'gallery', 5, 'Gallery'),
        ];
    }

    /**
     * @return PageSection[]
     */
    // Builds the Yummy detail-page sections owned by the shared CMS defaults. //
    private function yummySections(int $pageId): array
    {
        return [
            $this->section($pageId, 'hero', 1, null, null, null, 'Taste Haarlem at'),
            $this->section($pageId, 'about_us', 2, 'About Us'),
            $this->section($pageId, 'sessions_timing', 3, 'Sessions & Timing'),
            $this->section($pageId, 'pricing', 4, 'Pricing'),
            $this->section($pageId, 'chef', 5, 'Chef'),
            $this->section($pageId, 'gallery', 6, 'Gallery'),
            $this->section($pageId, 'reservation', 7, 'Ready to Reserve?', 'Reserve your table to enjoy this Yummy experience.', 'Reservation Information', 'Fill out the form below to reserve your table'),
        ];
    }

    /**
     * @return PageSection[]
     */
    // Builds the Dance artist detail-page sections owned by the shared CMS defaults. //
    private function danceSections(int $pageId): array
    {
        return [
            $this->section($pageId, 'artist_hero', 1, null, null, 'Top Songs', 'Top Albums'),
            $this->section($pageId, 'artist_tracks', 2, 'Important tracks and albums'),
            $this->section($pageId, 'artist_career', 3, 'Career Stats'),
            $this->section($pageId, 'artist_schedule', 4, 'Event Schedule'),
            $this->section($pageId, 'artist_gallery', 5, 'Gallery'),
            $this->section($pageId, 'artist_platforms', 6),
        ];
    }

    /**
     * @return PageSection[]
     */
    // Builds the History detail-page sections owned by the shared CMS defaults. //
    private function historySections(int $pageId): array
    {
        return [
            $this->section($pageId, 'history_detail_hero', 1),
            $this->section($pageId, 'history_detail_explore', 2),
            $this->section($pageId, 'history_detail_significance', 3),
            $this->section($pageId, 'history_detail_relevance', 4),
            $this->section($pageId, 'history_detail_location', 5),
        ];
    }

    /**
     * @return PageSection[]
     */
    // Builds the Story detail-page sections owned by the shared CMS defaults. //
    private function storySections(int $pageId): array
    {
        return [
            $this->section($pageId, 'hero', 1),
            $this->section($pageId, 'story_info_panels', 2),
            $this->section($pageId, 'story_highlights', 3),
            $this->section($pageId, 'story_media_schedule', 4),
            $this->section($pageId, 'gallery', 5),
        ];
    }

    // Builds one default detail-page section row. //
    private function section(int $pageId, string $sectionType, int $sortOrder, ?string $title = null, ?string $content = null, ?string $subtitle = null, ?string $labelText = null): PageSection
    {
        return new PageSection(
            id: null,
            page_id: $pageId,
            section_type: $sectionType,
            title: $title,
            content: $content,
            image_url: null,
            sort_order: $sortOrder,
            is_visible: true,
            button_text: null,
            button_url: null,
            subtitle: $subtitle,
            label_text: $labelText,
            data: [],
        );
    }
}
