<?php

namespace App\Repository;

use App\Framework\BaseRepository;
use App\Models\CmsField;
use App\Models\CmsPage;
use App\Models\CmsSection;

final class StoryRepository extends BaseRepository implements IStoryRepository
{
    private const STORY_SLUG = 'story';
    private const STORY_EVENT = 'story';

    public function getStoryPage(): ?CmsPage
    {
        $row = $this->fetchOne(
            "SELECT * FROM cms_pages WHERE event_name=? ORDER BY id ASC LIMIT 1",
            [self::STORY_EVENT]
        );

        return $row ? $this->mapPage($row) : null;
    }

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

        return array_map(fn(array $row): CmsSection => $this->mapSection($row), $rows);
    }

    public function getSectionFields(int $sectionId): array
    {
        $rows = $this->fetchAll(
            "SELECT * FROM cms_fields WHERE section_id=? ORDER BY id ASC",
            [$sectionId]
        );

        return array_map(fn(array $row): CmsField => $this->mapField($row), $rows);
    }

    public function findMediaPathById(int $mediaId): ?string
    {
        $row = $this->fetchOne("SELECT file_path FROM cms_media WHERE id=? LIMIT 1", [$mediaId]);
        if (!$row) {
            return null;
        }

        $filePath = (string)($row['file_path'] ?? '');
        return $filePath !== '' ? $filePath : null;
    }

    public function upsertTextField(string $sectionKey, string $fieldKey, ?string $fieldLabel, string $textValue): void
    {
        $sectionId = $this->ensureStorySectionId($sectionKey);

        $existingField = $this->fetchOne(
            "SELECT id FROM cms_fields WHERE section_id=? AND field_key=? LIMIT 1",
            [$sectionId, $fieldKey]
        );

        if ($existingField) {
            $this->exec(
                "UPDATE cms_fields
                 SET field_label=?, field_type='text', text_value=?, number_value=NULL, boolean_value=NULL, media_id=NULL, updated_at=NOW()
                 WHERE id=?",
                [$fieldLabel, $textValue, (int)$existingField['id']]
            );

            return;
        }

        $this->exec(
            "INSERT INTO cms_fields (section_id, field_key, field_label, field_type, text_value, created_at, updated_at)
             VALUES (?, ?, ?, 'text', ?, NOW(), NOW())",
            [$sectionId, $fieldKey, $fieldLabel, $textValue]
        );
    }

    public function ensureTextFieldDefault(string $sectionKey, string $fieldKey, ?string $fieldLabel, string $defaultValue): void
    {
        $sectionId = $this->ensureStorySectionId($sectionKey);

        $existingField = $this->fetchOne(
            "SELECT id FROM cms_fields WHERE section_id=? AND field_key=? LIMIT 1",
            [$sectionId, $fieldKey]
        );

        if ($existingField) {
            return;
        }

        $this->exec(
            "INSERT INTO cms_fields (section_id, field_key, field_label, field_type, text_value, created_at, updated_at)
             VALUES (?, ?, ?, 'text', ?, NOW(), NOW())",
            [$sectionId, $fieldKey, $fieldLabel, $defaultValue]
        );
    }

    private function ensureStoryPageId(): int
    {
        $existingPage = $this->fetchOne(
            "SELECT id FROM cms_pages WHERE event_name=? ORDER BY id ASC LIMIT 1",
            [self::STORY_EVENT]
        );

        if ($existingPage) {
            return (int)$existingPage['id'];
        }

        return $this->insertId(
            "INSERT INTO cms_pages (slug, display_name, event_name, publication_status, created_at, updated_at)
             VALUES (?, 'Story', ?, 'draft', NOW(), NOW())",
            [self::STORY_SLUG, self::STORY_EVENT]
        );
    }

    private function ensureStorySectionId(string $sectionKey): int
    {
        $pageId = $this->ensureStoryPageId();
        $existingSection = $this->fetchOne(
            "SELECT id FROM cms_sections WHERE page_id=? AND section_key=? LIMIT 1",
            [$pageId, $sectionKey]
        );

        if ($existingSection) {
            return (int)$existingSection['id'];
        }

        return $this->insertId(
            "INSERT INTO cms_sections (page_id, section_key, section_title, display_order, is_enabled, created_at, updated_at)
             VALUES (?, ?, NULL, 1, 1, NOW(), NOW())",
            [$pageId, $sectionKey]
        );
    }

    private function mapPage(array $row): CmsPage
    {
        return new CmsPage(
            (int)($row['id'] ?? 0),
            (string)($row['slug'] ?? ''),
            (string)($row['display_name'] ?? ''),
            (string)($row['event_name'] ?? self::STORY_EVENT),
            (string)($row['publication_status'] ?? 'draft'),
            $row['published_at'] ?? null,
            isset($row['updated_by_user_id']) ? (int)$row['updated_by_user_id'] : null,
            $row['created_at'] ?? null,
            $row['updated_at'] ?? null,
        );
    }

    private function mapSection(array $row): CmsSection
    {
        return new CmsSection(
            (int)($row['id'] ?? 0),
            (int)($row['page_id'] ?? 0),
            (string)($row['section_key'] ?? ''),
            $row['section_title'] ?? null,
            (int)($row['display_order'] ?? 1),
            (bool)($row['is_enabled'] ?? true),
            $row['created_at'] ?? null,
            $row['updated_at'] ?? null,
        );
    }

    private function mapField(array $row): CmsField
    {
        return new CmsField(
            (int)($row['id'] ?? 0),
            (int)($row['section_id'] ?? 0),
            (string)($row['field_key'] ?? ''),
            $row['field_label'] ?? null,
            (string)($row['field_type'] ?? 'text'),
            $row['text_value'] ?? null,
            isset($row['number_value']) ? (float)$row['number_value'] : null,
            isset($row['boolean_value']) ? (bool)$row['boolean_value'] : null,
            isset($row['media_id']) ? (int)$row['media_id'] : null,
            $row['created_at'] ?? null,
            $row['updated_at'] ?? null,
        );
    }
}
