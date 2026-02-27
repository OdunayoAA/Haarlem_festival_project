<?php

namespace App\Repository;

use App\Framework\BaseRepository;
use App\Models\CmsField;
use App\Models\CmsPage;
use App\Models\CmsSection;

abstract class EventCmsRepository extends BaseRepository
{
    // Reusable for all event repositories: finds a CMS page id by event_name.
    protected function findPageIdByEventName(string $eventName): ?int
    {
        $row = $this->fetchOne(
            'SELECT id FROM cms_pages WHERE event_name = ? ORDER BY id ASC LIMIT 1',
            [$eventName]
        );

        return $row ? (int)$row['id'] : null;
    }

    // Reusable for all event repositories: ensures the event page exists and returns page id.
    protected function ensureEventPageId(string $slug, string $eventName, string $displayName): int
    {
        $existingPageId = $this->findPageIdByEventName($eventName);
        if ($existingPageId !== null) {
            return $existingPageId;
        }

        return $this->insertId(
            'INSERT INTO cms_pages (slug, display_name, event_name, publication_status, created_at, updated_at)
             VALUES (?, ?, ?, \'draft\', NOW(), NOW())',
            [$slug, $displayName, $eventName]
        );
    }

    // Reusable for all event repositories: ensures section exists for a page and returns section id.
    protected function ensureSectionId(int $pageId, string $sectionKey, ?string $sectionTitle = null): int
    {
        $existingSection = $this->fetchOne(
            'SELECT id FROM cms_sections WHERE page_id = ? AND section_key = ? LIMIT 1',
            [$pageId, $sectionKey]
        );

        if ($existingSection) {
            return (int)$existingSection['id'];
        }

        $resolvedSectionTitle = $sectionTitle ?? ucwords(str_replace('_', ' ', $sectionKey));

        return $this->insertId(
            'INSERT INTO cms_sections (page_id, section_key, section_title, display_order, is_enabled, created_at, updated_at)
             VALUES (?, ?, ?, 1, 1, NOW(), NOW())',
            [$pageId, $sectionKey, $resolvedSectionTitle]
        );
    }

    // Reusable for all event repositories: returns an existing field id for a section/field key pair.
    protected function findFieldId(int $sectionId, string $fieldKey): ?int
    {
        $existingField = $this->fetchOne(
            'SELECT id FROM cms_fields WHERE section_id = ? AND field_key = ? LIMIT 1',
            [$sectionId, $fieldKey]
        );

        return $existingField ? (int)$existingField['id'] : null;
    }

    // Reusable for all event repositories: updates or inserts a field value with proper type columns.
    protected function upsertFieldValue(
        int $pageId,
        string $sectionKey,
        string $fieldKey,
        string $fieldType,
        ?string $fieldLabel,
        mixed $value,
        ?string $sectionTitle = null
    ): void {
        $sectionId = $this->ensureSectionId($pageId, $sectionKey, $sectionTitle);
        $fieldId = $this->findFieldId($sectionId, $fieldKey);
        [$textValue, $numberValue] = $this->splitValueByFieldType($fieldType, $value);

        if ($fieldId !== null) {
            $this->exec(
                'UPDATE cms_fields
                 SET field_label = ?, field_type = ?, text_value = ?, number_value = ?, boolean_value = NULL, media_id = NULL, updated_at = NOW()
                 WHERE id = ?',
                [$fieldLabel, $fieldType, $textValue, $numberValue, $fieldId]
            );
            return;
        }

        $this->exec(
            'INSERT INTO cms_fields (section_id, field_key, field_label, field_type, text_value, number_value, boolean_value, media_id, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, NULL, NULL, NOW(), NOW())',
            [$sectionId, $fieldKey, $fieldLabel, $fieldType, $textValue, $numberValue]
        );
    }

    // Reusable for all event repositories: inserts default only when the field does not exist.
    protected function ensureFieldDefault(
        int $pageId,
        string $sectionKey,
        string $fieldKey,
        string $fieldType,
        ?string $fieldLabel,
        mixed $defaultValue,
        ?string $sectionTitle = null
    ): void {
        $sectionId = $this->ensureSectionId($pageId, $sectionKey, $sectionTitle);
        if ($this->findFieldId($sectionId, $fieldKey) !== null) {
            return;
        }

        [$textValue, $numberValue] = $this->splitValueByFieldType($fieldType, $defaultValue);

        $this->exec(
            'INSERT INTO cms_fields (section_id, field_key, field_label, field_type, text_value, number_value, boolean_value, media_id, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, NULL, NULL, NOW(), NOW())',
            [$sectionId, $fieldKey, $fieldLabel, $fieldType, $textValue, $numberValue]
        );
    }

    // Reusable for all event repositories: normalizes value storage by cms field_type.
    protected function splitValueByFieldType(string $fieldType, mixed $value): array
    {
        if ($fieldType === 'number') {
            return [null, (float)$value];
        }

        if ($value === null) {
            return [null, null];
        }

        return [(string)$value, null];
    }

    // Reusable for all event repositories: converts raw cms row columns into a typed runtime value.
    protected function extractStoredFieldValue(array $row): mixed
    {
        $fieldType = (string)($row['field_type'] ?? 'text');

        if ($fieldType === 'number') {
            return isset($row['number_value']) ? (int)$row['number_value'] : 0;
        }

        return $row['text_value'] ?? null;
    }

    // Reusable for all event repositories: maps a cms_pages database row into a CmsPage model.
    protected function mapCmsPageRow(array $row, string $defaultEventName): CmsPage
    {
        return new CmsPage(
            (int)($row['id'] ?? 0),
            (string)($row['slug'] ?? ''),
            (string)($row['display_name'] ?? ''),
            (string)($row['event_name'] ?? $defaultEventName),
            (string)($row['publication_status'] ?? 'draft'),
            $row['published_at'] ?? null,
            isset($row['updated_by_user_id']) ? (int)$row['updated_by_user_id'] : null,
            $row['created_at'] ?? null,
            $row['updated_at'] ?? null,
        );
    }

    // Reusable for all event repositories: maps a cms_sections database row into a CmsSection model.
    protected function mapCmsSectionRow(array $row): CmsSection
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

    // Reusable for all event repositories: maps a cms_fields database row into a CmsField model.
    protected function mapCmsFieldRow(array $row): CmsField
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
