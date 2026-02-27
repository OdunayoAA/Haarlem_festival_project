<?php

namespace App\Repository;

use App\Models\CmsField;
use App\Models\CmsPage;
use App\Models\CmsSection;

final class StoryRepository extends EventCmsRepository implements IStoryRepository
{
    private const STORY_SLUG = 'story';
    private const STORY_EVENT = 'story';

    // get the main story page (CmsPage) for the event
    public function getStoryPage(): ?CmsPage
    {
        $row = $this->fetchOne(
            "SELECT * FROM cms_pages WHERE event_name=? ORDER BY id ASC LIMIT 1",
            [self::STORY_EVENT]
        );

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
            "SELECT * FROM cms_sections WHERE page_id=? ORDER BY display_order ASC, id ASC",
            [$storyPage->id]
        );

        return array_map(fn(array $row): CmsSection => $this->mapCmsSectionRow($row), $rows);
    }

    // get all fields for a given section
    public function getSectionFields(int $sectionId): array
    {
        $rows = $this->fetchAll(
            "SELECT * FROM cms_fields WHERE section_id=? ORDER BY id ASC",
            [$sectionId]
        );

        return array_map(fn(array $row): CmsField => $this->mapCmsFieldRow($row), $rows);
    }

    // find the file path for a media item by its ID
    public function findMediaPathById(int $mediaId): ?string
    {
        $row = $this->fetchOne("SELECT file_path FROM cms_media WHERE id=? LIMIT 1", [$mediaId]);
        if (!$row) {
            return null;
        }

        $filePath = (string)($row['file_path'] ?? '');
        return $filePath !== '' ? $filePath : null;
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
        return $this->ensureEventPageId(self::STORY_SLUG, self::STORY_EVENT, 'Story');
    }
}
