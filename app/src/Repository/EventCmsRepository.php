<?php

namespace App\Repository;

use App\Framework\BaseRepository;
use App\Models\CmsField;
use App\Models\CmsPage;
use App\Models\CmsSection;

abstract class EventCmsRepository extends BaseRepository
{
    private const FIELD_TITLE_PREFIX = '__field__:';

    // Reusable for all event repositories: finds a page id by logical event name.
    protected function findPageIdByEventName(string $eventName): ?int
    {
        $normalizedEventName = $this->normalizeEventName($eventName);

        if ($normalizedEventName === 'homepage') {
            $row = $this->fetchOne(
                'SELECT id FROM pages WHERE slug IN (\'home\', \'homepage\') ORDER BY id ASC LIMIT 1'
            );

            return $row ? (int)$row['id'] : null;
        }

        $eventTypeCandidates = $this->eventTypeCandidates($normalizedEventName);
        $placeholders = implode(', ', array_fill(0, count($eventTypeCandidates), '?'));

        $row = $this->fetchOne(
            "SELECT p.id
             FROM pages p
             INNER JOIN event_types et ON et.id = p.event_type_id
             WHERE LOWER(et.name) IN ($placeholders)
             ORDER BY p.id ASC
             LIMIT 1",
            $eventTypeCandidates
        );

        return $row ? (int)$row['id'] : null;
    }

    // Reusable for all event repositories: ensures the page exists and returns page id.
    protected function ensureEventPageId(string $slug, string $eventName, string $displayName): int
    {
        $existingPageId = $this->findPageIdByEventName($eventName);
        if ($existingPageId !== null) {
            return $existingPageId;
        }

        $normalizedEventName = $this->normalizeEventName($eventName);
        $resolvedSlug = $this->resolvePageSlug($slug, $normalizedEventName);

        $existingSlugPage = $this->fetchOne('SELECT id FROM pages WHERE slug = ? LIMIT 1', [$resolvedSlug]);
        if ($existingSlugPage) {
            return (int)$existingSlugPage['id'];
        }

        $eventTypeId = $this->resolveEventTypeId($normalizedEventName);

        return $this->insertId(
            'INSERT INTO pages (event_id, event_type_id, title, slug, created_by)
             VALUES (NULL, ?, ?, ?, 1)',
            [$eventTypeId, $displayName, $resolvedSlug]
        );
    }

    // Reusable for all event repositories: ensures section exists for a page and returns section row id.
    protected function ensureSectionId(int $pageId, string $sectionKey, ?string $sectionTitle = null): int
    {
        $existingSection = $this->fetchOne(
            'SELECT id FROM page_sections WHERE page_id = ? AND section_type = ? ORDER BY id ASC LIMIT 1',
            [$pageId, $sectionKey]
        );

        if ($existingSection) {
            return (int)$existingSection['id'];
        }

        $resolvedSectionTitle = $sectionTitle ?? ucwords(str_replace('_', ' ', $sectionKey));

        return $this->insertId(
            'INSERT INTO page_sections (page_id, section_type, title, content, image_url)
             VALUES (?, ?, ?, NULL, NULL)',
            [$pageId, $sectionKey, $resolvedSectionTitle]
        );
    }

    // Reusable for all event repositories: returns an existing row id for a section/field key pair.
    protected function findFieldId(int $sectionId, string $fieldKey): ?int
    {
        $section = $this->fetchOne(
            'SELECT page_id, section_type FROM page_sections WHERE id = ? LIMIT 1',
            [$sectionId]
        );

        if (!$section) {
            return null;
        }

        $existingField = $this->fetchOne(
            'SELECT id FROM page_sections WHERE page_id = ? AND section_type = ? AND title IN (?, ?) ORDER BY id ASC LIMIT 1',
            [(int)$section['page_id'], (string)$section['section_type'], $this->encodeFieldTitle($fieldKey), trim($fieldKey)]
        );

        return $existingField ? (int)$existingField['id'] : null;
    }

    // Reusable for all event repositories: updates or inserts a field value in page_sections.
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
        $resolvedValue = $fieldType === 'number' ? (string)$numberValue : $textValue;

        if ($fieldId !== null) {
            $this->exec(
                'UPDATE page_sections
                 SET content = ?
                 WHERE id = ?',
                [$resolvedValue, $fieldId]
            );
            return;
        }

        $this->exec(
            'INSERT INTO page_sections (page_id, section_type, title, content, image_url)
             VALUES (?, ?, ?, ?, NULL)',
            [$pageId, $sectionKey, $this->encodeFieldTitle($fieldKey), $resolvedValue]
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
        $resolvedValue = $fieldType === 'number' ? (string)$numberValue : $textValue;

        $this->exec(
            'INSERT INTO page_sections (page_id, section_type, title, content, image_url)
             VALUES (?, ?, ?, ?, NULL)',
            [$pageId, $sectionKey, $this->encodeFieldTitle($fieldKey), $resolvedValue]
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
            if (isset($row['number_value'])) {
                return (int)$row['number_value'];
            }

            return isset($row['text_value']) ? (int)$row['text_value'] : 0;
        }

        if (array_key_exists('text_value', $row)) {
            return $row['text_value'];
        }

        return $row['content'] ?? null;
    }

    // Reusable for all event repositories: maps a pages row into a CmsPage model.
    protected function mapCmsPageRow(array $row, string $defaultEventName): CmsPage
    {
        return new CmsPage(
            (int)($row['id'] ?? 0),
            (string)($row['slug'] ?? ''),
            (string)($row['title'] ?? ''),
            $this->normalizeEventName($defaultEventName),
            'published',
            null,
            null,
            $row['created_at'] ?? null,
            $row['created_at'] ?? null,
        );
    }

    // Reusable for all event repositories: maps a page_sections row into a CmsSection model.
    protected function mapCmsSectionRow(array $row): CmsSection
    {
        return new CmsSection(
            (int)($row['id'] ?? 0),
            (int)($row['page_id'] ?? 0),
            (string)($row['section_type'] ?? ''),
            $row['title'] ?? null,
            (int)($row['id'] ?? 1),
            true,
            $row['created_at'] ?? null,
            $row['updated_at'] ?? null,
        );
    }

    // Reusable for all event repositories: maps a page_sections row into a CmsField model.
    protected function mapCmsFieldRow(array $row): CmsField
    {
        $fieldType = (string)($row['field_type'] ?? 'text');
        $textValue = $row['text_value'] ?? ($row['content'] ?? null);
        $numberValue = null;

        if ($fieldType === 'number' && $textValue !== null && is_numeric((string)$textValue)) {
            $numberValue = (float)$textValue;
        }

        return new CmsField(
            (int)($row['id'] ?? 0),
            (int)($row['section_id'] ?? $row['page_id'] ?? 0),
            $this->decodeFieldKey((string)($row['field_key'] ?? $row['title'] ?? '')),
            $row['field_label'] ?? null,
            $fieldType,
            $textValue !== null ? (string)$textValue : null,
            $numberValue,
            isset($row['boolean_value']) ? (bool)$row['boolean_value'] : null,
            isset($row['media_id']) ? (int)$row['media_id'] : null,
            $row['created_at'] ?? null,
            $row['updated_at'] ?? null,
        );
    }

    private function normalizeEventName(string $eventName): string
    {
        return strtolower(trim($eventName));
    }

    /**
     * @return list<string>
     */
    private function eventTypeCandidates(string $normalizedEventName): array
    {
        if ($normalizedEventName === 'story') {
            return ['stories', 'story'];
        }

        if (str_ends_with($normalizedEventName, 'ies')) {
            return [$normalizedEventName, substr($normalizedEventName, 0, -3) . 'y'];
        }

        if (str_ends_with($normalizedEventName, 's')) {
            return [$normalizedEventName, rtrim($normalizedEventName, 's')];
        }

        return [$normalizedEventName, $normalizedEventName . 's'];
    }

    private function resolvePageSlug(string $slug, string $normalizedEventName): string
    {
        if ($normalizedEventName === 'homepage') {
            return 'home';
        }

        if ($normalizedEventName === 'story') {
            return 'stories';
        }

        return $slug;
    }

    private function resolveEventTypeId(string $normalizedEventName): ?int
    {
        if ($normalizedEventName === 'homepage') {
            return null;
        }

        $eventTypeCandidates = $this->eventTypeCandidates($normalizedEventName);
        $placeholders = implode(', ', array_fill(0, count($eventTypeCandidates), '?'));

        $row = $this->fetchOne(
            "SELECT id FROM event_types WHERE LOWER(name) IN ($placeholders) ORDER BY id ASC LIMIT 1",
            $eventTypeCandidates
        );

        return $row ? (int)$row['id'] : null;
    }

    protected function fieldTitlePrefix(): string
    {
        return self::FIELD_TITLE_PREFIX;
    }

    protected function encodeFieldTitle(string $fieldKey): string
    {
        return self::FIELD_TITLE_PREFIX . trim($fieldKey);
    }

    protected function decodeFieldKey(string $storedTitle): string
    {
        if (str_starts_with($storedTitle, self::FIELD_TITLE_PREFIX)) {
            return substr($storedTitle, strlen(self::FIELD_TITLE_PREFIX));
        }

        return $storedTitle;
    }
}
