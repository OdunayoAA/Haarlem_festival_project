<?php

namespace App\Repository;

use App\Models\CmsField;
use App\Models\CmsPage;
use App\Models\CmsSection;

final class StoryRepository extends EventCmsRepository implements IStoryRepository
{
    private const STORY_SLUG = 'stories';
    private const STORY_EVENT = 'story';
    private const DETAIL_TOP_SECTION_ID = 900001;
    private const DETAIL_INFO_LEFT_SECTION_ID = 900002;
    private const DETAIL_INFO_RIGHT_SECTION_ID = 900003;
    private const DETAIL_GENERAL_SECTION_ID = 900004;
    private const DETAIL_MEDIA_SECTION_ID = 900005;
    private const DETAIL_HIGHLIGHTS_SECTION_ID = 900006;
    private const DETAIL_GALLERY_SECTION_ID = 900007;

    // get the main story page (CmsPage) for the event
    public function getStoryPage(): ?CmsPage
    {
        $storyPageId = $this->findPageIdByEventName(self::STORY_EVENT);
        if ($storyPageId === null) {
            return null;
        }

        $row = $this->fetchOne('SELECT * FROM pages WHERE id = ? LIMIT 1', [$storyPageId]);

        return $row ? $this->mapCmsPageRow($row, self::STORY_EVENT) : null;
    }

    // get all sections for the story page
    public function getStorySections(): array
    {
        $storyPage = $this->getStoryPage();
        if (!$storyPage?->id) {
            return [];
        }

        $rows = $this->fetchAll(
            "SELECT MIN(id) AS id,
                    page_id,
                    CASE
                        WHEN section_type = 'hero_banner' THEN 'hero'
                        WHEN section_type = 'about_section' THEN 'about'
                        WHEN section_type = 'how_it_works' THEN 'highlights'
                        WHEN section_type = 'story_cards' THEN 'promo'
                        ELSE section_type
                    END AS section_type,
                    MAX(title) AS title
             FROM page_sections
             WHERE page_id = ?
             GROUP BY page_id,
                      CASE
                          WHEN section_type = 'hero_banner' THEN 'hero'
                          WHEN section_type = 'about_section' THEN 'about'
                          WHEN section_type = 'how_it_works' THEN 'highlights'
                          WHEN section_type = 'story_cards' THEN 'promo'
                          ELSE section_type
                      END
             ORDER BY MIN(id) ASC",
            [$storyPage->id]
        );

        $sections = array_map(fn(array $row): CmsSection => $this->mapCmsSectionRow($row), $rows);

        if ($this->fetchPrimaryStoryDetailContext() !== null) {
            $sections[] = new CmsSection(self::DETAIL_TOP_SECTION_ID, (int)$storyPage->id, 'detail_top', 'Detail Top');
            $sections[] = new CmsSection(self::DETAIL_INFO_LEFT_SECTION_ID, (int)$storyPage->id, 'detail_info_left', 'Detail Info Left');
            $sections[] = new CmsSection(self::DETAIL_INFO_RIGHT_SECTION_ID, (int)$storyPage->id, 'detail_info_right', 'Detail Info Right');
            $sections[] = new CmsSection(self::DETAIL_GENERAL_SECTION_ID, (int)$storyPage->id, 'detail_general', 'Detail General');
            $sections[] = new CmsSection(self::DETAIL_MEDIA_SECTION_ID, (int)$storyPage->id, 'detail_media', 'Detail Media');
            $sections[] = new CmsSection(self::DETAIL_HIGHLIGHTS_SECTION_ID, (int)$storyPage->id, 'detail_highlights', 'Detail Highlights');
            $sections[] = new CmsSection(self::DETAIL_GALLERY_SECTION_ID, (int)$storyPage->id, 'detail_gallery', 'Detail Gallery');
        }

        return $sections;
    }

    // get all fields for a given section
    public function getSectionFields(int $sectionId): array
    {
        $syntheticDetailFields = $this->getSyntheticDetailSectionFields($sectionId);
        if ($syntheticDetailFields !== null) {
            return $syntheticDetailFields;
        }

        $sectionRow = $this->fetchOne(
            "SELECT page_id,
                    CASE
                        WHEN section_type = 'hero_banner' THEN 'hero'
                        WHEN section_type = 'about_section' THEN 'about'
                        WHEN section_type = 'how_it_works' THEN 'highlights'
                        WHEN section_type = 'story_cards' THEN 'promo'
                        ELSE section_type
                    END AS logical_section
             FROM page_sections
             WHERE id = ?
             LIMIT 1",
            [$sectionId]
        );

        if (!$sectionRow) {
            return [];
        }

        $logicalSection = (string)($sectionRow['logical_section'] ?? '');

        $fieldRows = $this->fetchAll(
            "SELECT id, page_id, section_type, title, content, image_url
             FROM page_sections
             WHERE page_id = ?
               AND CASE
                     WHEN section_type = 'hero_banner' THEN 'hero'
                     WHEN section_type = 'about_section' THEN 'about'
                                         WHEN section_type = 'how_it_works' THEN 'highlights'
                                         WHEN section_type = 'story_cards' THEN 'promo'
                     ELSE section_type
                   END = ?
               AND title IS NOT NULL
             ORDER BY id ASC",
            [(int)$sectionRow['page_id'], $logicalSection]
        );

        $prefixedFieldRows = array_values(array_filter(
            $fieldRows,
            fn(array $row): bool => str_starts_with((string)($row['title'] ?? ''), $this->fieldTitlePrefix())
        ));

        if ($prefixedFieldRows !== []) {
            return array_map(fn(array $row): CmsField => $this->mapCmsFieldRow($row), $prefixedFieldRows);
        }

        return $this->mapSemanticRowsToFields($logicalSection, $fieldRows);
    }

    /**
     * @return array<int,CmsField>|null
     */
    private function getSyntheticDetailSectionFields(int $sectionId): ?array
    {
        $context = $this->fetchPrimaryStoryDetailContext();
        if ($context === null) {
            return null;
        }

        $eventTitle = (string)($context['event_title'] ?? 'Story Event');
        $eventDescription = (string)($context['event_description'] ?? '');
        $eventSlug = (string)($context['event_slug'] ?? '');
        $heroImage = $this->normalizeImagePath((string)($context['event_hero_image'] ?? ''));
        $aboutContent = (string)($context['about_content'] ?? $eventDescription);
        $aboutImage = $this->normalizeImagePath((string)($context['about_image'] ?? ''));
        $sessionsContent = (string)($context['sessions_content'] ?? '');
        $pricingContent = (string)($context['pricing_content'] ?? '');
        $galleryTitle = (string)($context['gallery_title'] ?? 'Gallery');
        $sessionDate = (string)($context['session_date'] ?? '');
        $startTime = (string)($context['start_time'] ?? '');
        $endTime = (string)($context['end_time'] ?? '');
        $sessionLanguage = (string)($context['session_language'] ?? '');
        $sessionRemarks = (string)($context['session_remarks'] ?? '');
        $locationName = (string)($context['location_name'] ?? '');

        if ($sectionId === self::DETAIL_TOP_SECTION_ID) {
            return [
                $this->buildSyntheticField(1, 'back_label', 'Back'),
                $this->buildSyntheticField(2, 'back_href', '/events/stories'),
                $this->buildSyntheticField(3, 'title', $eventTitle),
                $this->buildSyntheticField(4, 'paragraph_one', $aboutContent !== '' ? $aboutContent : $eventDescription),
                $this->buildSyntheticField(5, 'paragraph_two', $sessionsContent),
                $this->buildSyntheticField(6, 'paragraph_three', $pricingContent),
                $this->buildSyntheticField(7, 'image_url', $heroImage !== '' ? $heroImage : $aboutImage),
                $this->buildSyntheticField(8, 'image_caption', $eventTitle),
                $this->buildSyntheticField(9, 'reserve_label', 'Reserve your seat'),
                $this->buildSyntheticField(10, 'reserve_href', '/events/stories'),
            ];
        }

        if ($sectionId === self::DETAIL_INFO_LEFT_SECTION_ID) {
            $leftBody = trim($pricingContent . "\n" . $sessionRemarks);
            return [
                $this->buildSyntheticField(11, 'title', 'Tickets & More Informations'),
                $this->buildSyntheticField(12, 'body', $leftBody),
                $this->buildSyntheticField(13, 'note', 'Reservation is recommended choose a time slot in the schedule below.'),
            ];
        }

        if ($sectionId === self::DETAIL_INFO_RIGHT_SECTION_ID) {
            $rightBody = trim($sessionsContent . "\n" . $locationName);
            return [
                $this->buildSyntheticField(14, 'title', 'Sessions & Timing'),
                $this->buildSyntheticField(15, 'body', $rightBody),
            ];
        }

        if ($sectionId === self::DETAIL_GENERAL_SECTION_ID) {
            return [
                $this->buildSyntheticField(16, 'highlights_title', 'Story Highlights'),
                $this->buildSyntheticField(17, 'gallery_title', $galleryTitle !== '' ? $galleryTitle : 'Gallery'),
            ];
        }

        if ($sectionId === self::DETAIL_MEDIA_SECTION_ID) {
            $timeRange = trim($startTime . ($endTime !== '' ? '–' . $endTime : ''));
            return [
                $this->buildSyntheticField(18, 'left_image_url', $aboutImage),
                $this->buildSyntheticField(19, 'left_image_caption', 'Event preview'),
                $this->buildSyntheticField(20, 'right_image_url', $heroImage),
                $this->buildSyntheticField(21, 'right_image_caption', 'Schedule during the festival'),
                $this->buildSyntheticField(22, 'preview_title', $eventTitle),
                $this->buildSyntheticField(23, 'preview_meta', $sessionLanguage),
                $this->buildSyntheticField(24, 'preview_tip_primary', 'Ready to book?'),
                $this->buildSyntheticField(25, 'preview_tip_secondary', 'Open the schedule and reserve seats for your preferred language.'),
                $this->buildSyntheticField(26, 'schedule_intro', $eventTitle),
                $this->buildSyntheticField(27, 'schedule_day', $this->formatScheduleDay($sessionDate)),
                $this->buildSyntheticField(28, 'schedule_time', $timeRange),
                $this->buildSyntheticField(29, 'schedule_show', $eventTitle . ($locationName !== '' ? ' — ' . $locationName : '')),
                $this->buildSyntheticField(30, 'schedule_lang', $sessionLanguage),
                $this->buildSyntheticField(31, 'schedule_price', ''),
                $this->buildSyntheticField(32, 'schedule_note', $sessionRemarks),
            ];
        }

        if ($sectionId === self::DETAIL_HIGHLIGHTS_SECTION_ID) {
            $cardsJson = json_encode([
                [
                    'title' => $eventTitle,
                    'body' => $aboutContent,
                    'image' => $aboutImage !== '' ? $aboutImage : $heroImage,
                ],
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]';

            return [
                $this->buildSyntheticField(33, 'cards_json', $cardsJson),
            ];
        }

        if ($sectionId === self::DETAIL_GALLERY_SECTION_ID) {
            $imagesJson = json_encode([
                ['image' => $aboutImage !== '' ? $aboutImage : $heroImage, 'caption' => $eventTitle],
                ['image' => $heroImage !== '' ? $heroImage : $aboutImage, 'caption' => 'Stories in Haarlem'],
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]';

            return [
                $this->buildSyntheticField(34, 'images_json', $imagesJson),
            ];
        }

        return null;
    }

    private function fetchPrimaryStoryDetailContext(): ?array
    {
        return $this->fetchOne(
            "SELECT e.title AS event_title,
                    e.slug AS event_slug,
                    e.description AS event_description,
                    e.hero_image AS event_hero_image,
                    aus.content AS about_content,
                    aus.image_url AS about_image,
                    st.content AS sessions_content,
                    pr.content AS pricing_content,
                    ga.title AS gallery_title,
                    s.session_date,
                    s.start_time,
                    s.end_time,
                    s.language AS session_language,
                    s.remarks AS session_remarks,
                    l.name AS location_name
             FROM pages p
             INNER JOIN events e ON e.id = p.event_id
             INNER JOIN event_types et ON et.id = e.event_type_id
             LEFT JOIN page_sections aus ON aus.page_id = p.id AND aus.section_type = 'about_us'
             LEFT JOIN page_sections st ON st.page_id = p.id AND st.section_type = 'sessions_timing'
             LEFT JOIN page_sections pr ON pr.page_id = p.id AND pr.section_type = 'pricing'
             LEFT JOIN page_sections ga ON ga.page_id = p.id AND ga.section_type = 'gallery'
             LEFT JOIN sessions s ON s.event_id = e.id
             LEFT JOIN locations l ON l.id = s.location_id
             WHERE LOWER(et.name) = 'stories'
               AND p.event_id IS NOT NULL
             ORDER BY p.id ASC, s.session_date ASC, s.start_time ASC
             LIMIT 1"
        );
    }

    private function formatScheduleDay(string $sessionDate): string
    {
        if ($sessionDate === '') {
            return '';
        }

        $timestamp = strtotime($sessionDate);
        if ($timestamp === false) {
            return '';
        }

        return strtoupper((string)date('D', $timestamp));
    }

    /**
     * @param array<int,array<string,mixed>> $rows
     * @return array<int,CmsField>
     */
    private function mapSemanticRowsToFields(string $logicalSection, array $rows): array
    {
        if ($logicalSection === 'hero') {
            return $this->mapHeroSemanticFields($rows);
        }

        if ($logicalSection === 'about') {
            return $this->mapAboutSemanticFields($rows);
        }

        if ($logicalSection === 'highlights') {
            return $this->mapHighlightsSemanticFields($rows);
        }

        if ($logicalSection === 'promo') {
            return $this->mapPromoSemanticFields($rows);
        }

        return array_map(fn(array $row): CmsField => $this->mapCmsFieldRow($row), $rows);
    }

    /**
     * @param array<int,array<string,mixed>> $rows
     * @return array<int,CmsField>
     */
    private function mapHeroSemanticFields(array $rows): array
    {
        $hero = $this->firstRowBySectionType($rows, 'hero_banner');
        if ($hero === null) {
            return [];
        }

        $title = trim((string)($hero['title'] ?? ''));
        $heroTitle = $title;
        $heroSubline = '';

        if (str_contains($title, ' IN ')) {
            [$heroTitle, $heroSubline] = explode(' IN ', $title, 2);
            $heroTitle = trim($heroTitle);
            $heroSubline = 'IN ' . trim($heroSubline);
        }

        $baseId = (int)($hero['id'] ?? 0);

        return [
            $this->buildSyntheticField($baseId + 1, 'eyebrow', 'TELLING'),
            $this->buildSyntheticField($baseId + 2, 'title', $heroTitle !== '' ? $heroTitle : 'STORIES'),
            $this->buildSyntheticField($baseId + 3, 'subline', $heroSubline),
            $this->buildSyntheticField($baseId + 4, 'subtitle', (string)($hero['content'] ?? '')),
            $this->buildSyntheticField($baseId + 5, 'background_image_url', $this->normalizeImagePath((string)($hero['image_url'] ?? ''))),
        ];
    }

    /**
     * @param array<int,array<string,mixed>> $rows
     * @return array<int,CmsField>
     */
    private function mapAboutSemanticFields(array $rows): array
    {
        $about = $this->firstRowBySectionType($rows, 'about_section');
        if ($about === null) {
            return [];
        }

        $baseId = (int)($about['id'] ?? 0);

        return [
            $this->buildSyntheticField($baseId + 1, 'chip_label', 'About'),
            $this->buildSyntheticField($baseId + 2, 'title', (string)($about['title'] ?? '')),
            $this->buildSyntheticField($baseId + 3, 'paragraph_one', (string)($about['content'] ?? '')),
            $this->buildSyntheticField($baseId + 4, 'main_image_url', $this->normalizeImagePath((string)($about['image_url'] ?? ''))),
            $this->buildSyntheticField($baseId + 5, 'button_label', 'View details'),
            $this->buildSyntheticField($baseId + 6, 'button_href', '/events/stories/detail'),
            $this->buildSyntheticField($baseId + 7, 'secondary_button_label', 'Learn more'),
            $this->buildSyntheticField($baseId + 8, 'secondary_button_href', '/events/stories/detail'),
            $this->buildSyntheticField($baseId + 9, 'main_image_caption', 'Stories in Haarlem'),
        ];
    }

    /**
     * @param array<int,array<string,mixed>> $rows
     * @return array<int,CmsField>
     */
    private function mapHighlightsSemanticFields(array $rows): array
    {
        $howItWorks = array_values(array_filter(
            $rows,
            fn(array $row): bool => (string)($row['section_type'] ?? '') === 'how_it_works'
        ));
        usort(
            $howItWorks,
            fn(array $a, array $b): int => ((int)($a['id'] ?? 0)) <=> ((int)($b['id'] ?? 0))
        );

        $cards = [];

        foreach ($howItWorks as $step) {
            $cards[] = [
                'title' => (string)($step['title'] ?? ''),
                'meta' => 'How it works',
                'price' => '',
                'time' => '',
                'location' => (string)($step['content'] ?? ''),
                'image' => $this->normalizeImagePath((string)($step['image_url'] ?? '')),
                'href' => '/events/stories/detail',
            ];
        }

        $cardsJson = json_encode($cards, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]';
        $filtersCsv = implode(', ', array_map(fn(array $step): string => (string)($step['title'] ?? ''), $howItWorks));

        $baseId = (int)($rows[0]['id'] ?? 0);

        return [
            $this->buildSyntheticField($baseId + 1, 'title', 'Story Highlights'),
            $this->buildSyntheticField($baseId + 2, 'filters_label', 'Steps'),
            $this->buildSyntheticField($baseId + 3, 'filters_csv', $filtersCsv),
            $this->buildSyntheticField($baseId + 4, 'cards_json', $cardsJson),
        ];
    }

    /**
     * @param array<int,array<string,mixed>> $rows
     * @return array<int,CmsField>
     */
    private function mapPromoSemanticFields(array $rows): array
    {
        $promo = $this->firstRowBySectionType($rows, 'story_cards') ?? ($rows[0] ?? null);
        if ($promo === null) {
            return [];
        }

        $baseId = (int)($promo['id'] ?? 0);

        return [
            $this->buildSyntheticField($baseId + 1, 'title', (string)($promo['title'] ?? 'Our Story Events')),
            $this->buildSyntheticField($baseId + 2, 'body', (string)($promo['content'] ?? '')),
            $this->buildSyntheticField($baseId + 3, 'button_label', 'Explore all stories'),
            $this->buildSyntheticField($baseId + 4, 'button_href', '/events/stories'),
        ];
    }

    private function firstRowBySectionType(array $rows, string $sectionType): ?array
    {
        foreach ($rows as $row) {
            if ((string)($row['section_type'] ?? '') === $sectionType) {
                return $row;
            }
        }

        return null;
    }

    private function buildSyntheticField(int $id, string $fieldKey, string $value): CmsField
    {
        return new CmsField(
            $id,
            0,
            $fieldKey,
            null,
            'text',
            $value,
            null,
            null,
            null,
            null,
            null,
        );
    }

    private function normalizeImagePath(string $image): string
    {
        $trimmed = trim($image);
        if ($trimmed === '') {
            return '';
        }

        if (str_starts_with($trimmed, '/')) {
            return $trimmed;
        }

        return '/assets/media/' . $trimmed;
    }

    // find the file path for a media item by its ID
    public function findMediaPathById(int $mediaId): ?string
    {
        $row = $this->fetchOne('SELECT file_name FROM images WHERE id = ? LIMIT 1', [$mediaId]);
        if (!$row) {
            return null;
        }

        $fileName = trim((string)($row['file_name'] ?? ''));
        if ($fileName === '') {
            return null;
        }

        if (str_starts_with($fileName, '/')) {
            return $fileName;
        }

        return '/assets/media/' . $fileName;
    }

    // insert or update a text field value for a section
    public function upsertTextField(string $sectionKey, string $fieldKey, ?string $fieldLabel, string $textValue): void
    {
        $this->upsertFieldValue(
            $this->ensureStoryPageId(),
            $sectionKey,
            $fieldKey,
            'text',
            $fieldLabel,
            $textValue,
            null
        );
    }

    // ensure a text field has a default value (if not present)
    public function ensureTextFieldDefault(string $sectionKey, string $fieldKey, ?string $fieldLabel, string $defaultValue): void
    {
        $this->ensureFieldDefault(
            $this->ensureStoryPageId(),
            $sectionKey,
            $fieldKey,
            'text',
            $fieldLabel,
            $defaultValue,
            null
        );
    }

    // get or create the story page ID for this event
    private function ensureStoryPageId(): int
    {
        return $this->ensureEventPageId(self::STORY_SLUG, self::STORY_EVENT, 'Stories in Haarlem');
    }
}
