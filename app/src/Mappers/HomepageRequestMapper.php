<?php

namespace App\Mappers;

use App\Dto\Homepage\HomepageData;
use App\Models\PageSection;
use App\Services\ImageUploadService;

final class HomepageRequestMapper
{
    // Initialize homepage mapper with reusable image upload service.
    public function __construct(private ImageUploadService $imageUploadService) {}

    /**
     * @param PageSection[] $existingSections
     */
    // Map raw homepage request data into one typed homepage DTO payload.
    public function map(array $postData, array $fileData, array $existingSections = []): HomepageData
    {
        return new HomepageData(
            hero: [
                'imagePath' => $this->resolveImage($postData, $fileData, $existingSections, 'hero_image_path', 'hero_image_path'),
                'kicker' => $this->getStringField($postData, 'hero_kicker'),
                'title' => $this->getStringField($postData, 'hero_title'),
                'subtitle' => $this->getStringField($postData, 'hero_subtitle'),
            ],
            stats: [
                'days' => $this->getPositiveIntField($postData, 'stats_days'),
                'eventCount' => $this->getPositiveIntField($postData, 'stats_event_count'),
                'venueCountLabel' => $this->getStringField($postData, 'stats_venue_count_label'),
                'imageLeftPath' => $this->resolveImage($postData, $fileData, $existingSections, 'stats_image_left_path', 'stats_image_left_path'),
                'imageRightPath' => $this->resolveImage($postData, $fileData, $existingSections, 'stats_image_right_path', 'stats_image_right_path'),
            ],
            about: [
                'kicker' => $this->getStringField($postData, 'about_kicker'),
                'title' => $this->getStringField($postData, 'about_title'),
                'bodyHtml' => $this->getSanitizedHtmlField($postData, 'about_body_html'),
            ],
            explore: [
                'kicker' => $this->getStringField($postData, 'explore_kicker'),
                'title' => $this->getStringField($postData, 'explore_title'),
                'bodyHtml' => $this->getSanitizedHtmlField($postData, 'explore_body_html'),
                'buttonLabel' => $this->getStringField($postData, 'explore_btn_label'),
                'buttonHref' => $this->getInternalUrl($postData, 'explore_btn_href'),
            ],
            exploreTiles: [
                'a' => [
                    'mode' => $this->getDisplayMode($postData, 'explore_tile_a_mode'),
                    'text' => $this->getOptionalStringField($postData, 'explore_tile_a_text'),
                    'imagePath' => $this->resolveImage($postData, $fileData, $existingSections, 'explore_tile_a_image_path', 'explore_tile_a_image_path'),
                ],
                'b' => [
                    'mode' => $this->getDisplayMode($postData, 'explore_tile_b_mode'),
                    'text' => $this->getOptionalStringField($postData, 'explore_tile_b_text'),
                    'imagePath' => $this->resolveImage($postData, $fileData, $existingSections, 'explore_tile_b_image_path', 'explore_tile_b_image_path'),
                ],
                'c' => [
                    'mode' => $this->getDisplayMode($postData, 'explore_tile_c_mode'),
                    'text' => $this->getOptionalStringField($postData, 'explore_tile_c_text'),
                    'imagePath' => $this->resolveImage($postData, $fileData, $existingSections, 'explore_tile_c_image_path', 'explore_tile_c_image_path'),
                ],
                'd' => [
                    'mode' => $this->getDisplayMode($postData, 'explore_tile_d_mode'),
                    'text' => $this->getOptionalStringField($postData, 'explore_tile_d_text'),
                    'imagePath' => $this->resolveImage($postData, $fileData, $existingSections, 'explore_tile_d_image_path', 'explore_tile_d_image_path'),
                ],
            ],
            history: [
                'imagePath' => $this->resolveImage($postData, $fileData, $existingSections, 'history_image_path', 'history_image_path'),
                'kicker' => $this->getStringField($postData, 'history_kicker'),
                'title' => $this->getStringField($postData, 'history_title'),
                'bodyHtml' => $this->getSanitizedHtmlField($postData, 'history_body_html'),
                'buttonLabel' => $this->getStringField($postData, 'history_btn_label'),
                'buttonHref' => $this->getInternalUrl($postData, 'history_btn_href'),
            ],
            stories: [
                'imagePath' => $this->resolveImage($postData, $fileData, $existingSections, 'stories_image_path', 'stories_image_path'),
                'kicker' => $this->getStringField($postData, 'stories_kicker'),
                'title' => $this->getStringField($postData, 'stories_title'),
                'bodyHtml' => $this->getSanitizedHtmlField($postData, 'stories_body_html'),
                'buttonLabel' => $this->getStringField($postData, 'stories_btn_label'),
                'buttonHref' => $this->getInternalUrl($postData, 'stories_btn_href'),
            ],
            promoJazz: [
                'tag' => $this->getStringField($postData, 'promo_jazz_tag'),
                'title' => $this->getStringField($postData, 'promo_jazz_title'),
                'body' => $this->getStringField($postData, 'promo_jazz_body'),
                'imagePath' => $this->resolveImage($postData, $fileData, $existingSections, 'promo_jazz_image_path', 'promo_jazz_image_path'),
                'buttonLabel' => $this->getStringField($postData, 'promo_jazz_btn_label'),
                'buttonHref' => $this->getInternalUrl($postData, 'promo_jazz_btn_href'),
            ],
            promoLate: [
                'tag' => $this->getStringField($postData, 'promo_late_tag'),
                'title' => $this->getStringField($postData, 'promo_late_title'),
                'body' => $this->getStringField($postData, 'promo_late_body'),
                'imagePath' => $this->resolveImage($postData, $fileData, $existingSections, 'promo_late_image_path', 'promo_late_image_path'),
                'buttonLabel' => $this->getStringField($postData, 'promo_late_btn_label'),
                'buttonHref' => $this->getInternalUrl($postData, 'promo_late_btn_href'),
            ],
            food: [
                'bgWord' => $this->getStringField($postData, 'food_bg_word'),
                'title' => $this->getStringField($postData, 'food_title'),
                'subtitle' => $this->getStringField($postData, 'food_subtitle'),
                'bodyHtml' => $this->getSanitizedHtmlField($postData, 'food_body_html'),
                'buttonLabel' => $this->getStringField($postData, 'food_btn_label'),
                'buttonHref' => $this->getInternalUrl($postData, 'food_btn_href'),
                'imageLeftPath' => $this->resolveImage($postData, $fileData, $existingSections, 'food_image_left_path', 'food_image_left_path'),
                'imageRightPath' => $this->resolveImage($postData, $fileData, $existingSections, 'food_image_right_path', 'food_image_right_path'),
            ],
            locations: [
                'title' => $this->getStringField($postData, 'locations_title'),
                'subtitle' => $this->getStringField($postData, 'locations_subtitle'),
                'filterTitle' => $this->getStringField($postData, 'locations_filter_title'),
                'filterHelp' => $this->getStringField($postData, 'locations_filter_help'),
                'filterShowAllLabel' => $this->getStringField($postData, 'locations_filter_show_all_label'),
                'filterFoodLabel' => $this->getStringField($postData, 'locations_filter_food_label'),
                'filterMusicLabel' => $this->getStringField($postData, 'locations_filter_music_label'),
                'filterJazzLabel' => $this->getStringField($postData, 'locations_filter_jazz_label'),
                'filterStoryLabel' => $this->getStringField($postData, 'locations_filter_story_label'),
                'filterHistoryLabel' => $this->getStringField($postData, 'locations_filter_history_label'),
                'filterDanceLabel' => $this->getStringField($postData, 'locations_filter_dance_label'),
                'bodyHtml' => $this->getSanitizedHtmlField($postData, 'locations_body_html'),
                'mapImagePath' => $this->resolveImage($postData, $fileData, $existingSections, 'locations_map_image_path', 'locations_map_image_path'),
            ],
        );
    }

    /** @param PageSection[] $existingSections */
    // Resolve image field value from upload, current post value, or modern section rows.
    private function resolveImage(
        array $postData,
        array $fileData,
        array $existingSections,
        string $fileInput,
        string $fieldKey,
    ): ?string {
        $storedImage = $this->imageUploadService->store($fileData[$fileInput] ?? null);
        if ($storedImage !== null) {
            return $storedImage;
        }

        $current = trim((string)($postData[$fileInput . '_current'] ?? ''));
        if ($current !== '') {
            return $current;
        }

        $modernValue = $this->findImageFromModernSections($existingSections, $fieldKey);
        if ($modernValue !== null && $modernValue !== '') {
            return $modernValue;
        }

        return null;
    }

    /** @param PageSection[] $sections */
    // Resolve image paths from the new section-type homepage storage format.
    private function findImageFromModernSections(array $sections, string $fieldKey): ?string
    {
        return match ($fieldKey) {
            'hero_image_path' => $this->findSectionByType($sections, 'hero')?->image_url,
            'stats_image_left_path' => (string)($this->decodeSectionPayload($this->findSectionByType($sections, 'stats')?->content)['imageLeftPath'] ?? ''),
            'stats_image_right_path' => (string)($this->decodeSectionPayload($this->findSectionByType($sections, 'stats')?->content)['imageRightPath'] ?? ''),
            'explore_tile_a_image_path' => $this->findSectionByType($sections, 'explore_tile_a')?->image_url,
            'explore_tile_b_image_path' => $this->findSectionByType($sections, 'explore_tile_b')?->image_url,
            'explore_tile_c_image_path' => $this->findSectionByType($sections, 'explore_tile_c')?->image_url,
            'explore_tile_d_image_path' => $this->findSectionByType($sections, 'explore_tile_d')?->image_url,
            'history_image_path' => $this->findSectionByType($sections, 'history')?->image_url,
            'stories_image_path' => $this->findSectionByType($sections, 'stories')?->image_url,
            'promo_jazz_image_path' => $this->findSectionByType($sections, 'promo_jazz')?->image_url,
            'promo_late_image_path' => $this->findSectionByType($sections, 'promo_late')?->image_url,
            'food_image_left_path' => (string)($this->decodeSectionPayload($this->findSectionByType($sections, 'food')?->content)['imageLeftPath'] ?? ''),
            'food_image_right_path' => (string)($this->decodeSectionPayload($this->findSectionByType($sections, 'food')?->content)['imageRightPath'] ?? ''),
            'locations_map_image_path' => $this->findSectionByType($sections, 'locations')?->image_url,
            default => null,
        };
    }

    /** @param PageSection[] $sections */
    // Find the first section row by section type.
    private function findSectionByType(array $sections, string $sectionType): ?PageSection
    {
        foreach ($sections as $section) {
            if ($section->section_type === $sectionType) {
                return $section;
            }
        }

        return null;
    }

    // Decode a JSON section payload into an associative array.
    private function decodeSectionPayload(?string $value): array
    {
        $decoded = json_decode((string)($value ?? ''), true);
        return is_array($decoded) ? $decoded : [];
    }

    // Sanitize one rich-text HTML field from request input.
    private function getSanitizedHtmlField(array $postData, string $fieldName): string
    {
        return $this->cleanHtml((string)($postData[$fieldName] ?? ''));
    }

    // Remove dangerous HTML tags and keep basic formatting tags.
    private function cleanHtml(string $html): string
    {
        $html = preg_replace('~<\s*script[^>]*>.*?<\s*/\s*script\s*>~is', '', $html) ?? '';
        return strip_tags($html, '<p><br><b><strong><i><em><ul><ol><li><a>');
    }

    // Normalize tile display mode to supported values.
    private function getDisplayMode(array $postData, string $fieldName): string
    {
        $modeValue = strtolower(trim((string)($postData[$fieldName] ?? '')));
        return in_array($modeValue, ['image', 'text'], true) ? $modeValue : '';
    }

    // Validate that a URL field remains internal-only or hash-link.
    private function getInternalUrl(array $postData, string $fieldName): string
    {
        $urlValue = trim((string)($postData[$fieldName] ?? ''));
        if ($urlValue === '') {
            return '';
        }

        if ($urlValue === '#' || str_starts_with($urlValue, '/')) {
            return $urlValue;
        }

        return '';
    }

    // Get one text field as trimmed string.
    private function getStringField(array $postData, string $fieldName): string
    {
        return trim((string)($postData[$fieldName] ?? ''));
    }

    // Get optional text field and return null when empty.
    private function getOptionalStringField(array $postData, string $fieldName): ?string
    {
        $value = trim((string)($postData[$fieldName] ?? ''));
        return $value === '' ? null : $value;
    }

    // Parse positive integer field without hardcoded default values.
    private function getPositiveIntField(array $postData, string $fieldName): int
    {
        $value = (int)($postData[$fieldName] ?? 0);
        return $value > 0 ? $value : 0;
    }
}