<?php

namespace App\Repositories\PageSection;

use App\Framework\BaseRepository;
use App\Models\Database\Content\PageSection;

class PageSectionRepository extends BaseRepository implements IPageSectionRepository
{
    private const SELECT_FIELDS = '
        id,
        page_id,
        section_type,
        title,
        content,
        image_url,
        sort_order,
        is_visible,
        button_text,
        button_url,
        subtitle,
        label_text
    ';

    private function hydratePageSectionFromRow(array $row): PageSection
    {
        return PageSection::fromRow($row);
    }

    /**
     * @return PageSection[]
     */
    public function findPageSectionsByPageId(int $pageId): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM page_sections
             WHERE page_id = ?
             ORDER BY sort_order ASC, id ASC',
            [$pageId]
        );

        return array_map(
            fn(array $row): PageSection => $this->hydratePageSectionFromRow($row),
            $rows
        );
    }

    /**
     * @param string[] $types
     * @return PageSection[]
     */
    public function findPageSectionsByPageIdAndTypes(int $pageId, array $types): array
    {
        if ($types === []) {
            return [];
        }

        $placeholders = $this->buildPlaceholders($types);

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM page_sections
             WHERE page_id = ?
               AND section_type IN (' . $placeholders . ')
             ORDER BY sort_order ASC, id ASC',
            [$pageId, ...$types]
        );

        return array_map(
            fn(array $row): PageSection => $this->hydratePageSectionFromRow($row),
            $rows
        );
    }

    /**
     * @param int[] $pageIds
     * @return array<int, PageSection[]>
     */
    public function findPageSectionsGroupedByPageId(array $pageIds): array
    {
        if ($pageIds === []) {
            return [];
        }

        $placeholders = $this->buildPlaceholders($pageIds);

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM page_sections
             WHERE page_id IN (' . $placeholders . ')
             ORDER BY page_id ASC, sort_order ASC, id ASC',
            $pageIds
        );

        $grouped = [];

        foreach ($rows as $row) {
            $section = $this->hydratePageSectionFromRow($row);
            $grouped[$section->pageId][] = $section;
        }

        return $grouped;
    }

    /**
     * @return string[]
     */
    // Loads the first existing detail-page section set for one event type so new events can reuse it.
    public function findDefaultSectionTypesForEventTypeId(int $eventTypeId): array
    {
        $rows = $this->fetchAll(
            'SELECT ps.section_type
             FROM page_sections ps
             WHERE ps.page_id = (
                 SELECT p.id
                 FROM pages p
                 JOIN events e ON e.id = p.event_id
                 JOIN page_sections seed_ps ON seed_ps.page_id = p.id
                 WHERE e.event_type_id = ?
                 GROUP BY p.id
                 ORDER BY p.id ASC
                 LIMIT 1
             )
             ORDER BY ps.sort_order ASC, ps.id ASC',
            [$eventTypeId]
        );

        return array_map(
            static fn(array $row): string => (string) ($row['section_type'] ?? ''),
            array_values(array_filter(
                $rows,
                static fn(array $row): bool => trim((string) ($row['section_type'] ?? '')) !== ''
            ))
        );
    }

    /**
     * @return string[]
     */
    // Loads the first existing section set for one page definition so new pages reuse the real template.
    public function findSectionTypesForPageDefinitionId(int $pageDefinitionId): array
    {
        $rows = $this->fetchAll(
            'SELECT ps.section_type
             FROM page_sections ps
             WHERE ps.page_id = (
                 SELECT p.id
                 FROM pages p
                 JOIN page_sections seed_ps ON seed_ps.page_id = p.id
                 WHERE p.page_definition_id = ?
                 GROUP BY p.id
                 ORDER BY p.id ASC
                 LIMIT 1
             )
             ORDER BY ps.sort_order ASC, ps.id ASC',
            [$pageDefinitionId]
        );

        return array_map(
            static fn(array $row): string => (string) ($row['section_type'] ?? ''),
            array_values(array_filter(
                $rows,
                static fn(array $row): bool => trim((string) ($row['section_type'] ?? '')) !== ''
            ))
        );
    }

    /**
     * @return string[]
     */
    // Loads the distinct section types already used by pages in the same shared CMS context.
    public function findAllowedSectionTypesForContext(?int $eventTypeId, bool $isDetailPage, bool $isFixedPage = false, ?string $slug = null): array
    {
        $conditions = [];
        $params = [];

        if ($isFixedPage) {
            $conditions[] = 'p.event_id IS NULL';
            $conditions[] = 'p.event_type_id IS NULL';

            if ($slug !== null && trim($slug) !== '') {
                $conditions[] = 'LOWER(p.slug) = ?';
                $params[] = strtolower(trim($slug));
            }
        } elseif ($isDetailPage) {
            if ($eventTypeId === null) {
                return [];
            }

            $conditions[] = 'p.event_id IS NOT NULL';
            $conditions[] = 'p.event_type_id = ?';
            $params[] = $eventTypeId;
        } else {
            if ($eventTypeId === null) {
                return [];
            }

            $conditions[] = 'p.event_id IS NULL';
            $conditions[] = 'p.event_type_id = ?';
            $params[] = $eventTypeId;
        }

        $rows = $this->fetchAll(
            'SELECT ps.section_type
             FROM page_sections ps
             INNER JOIN pages p ON p.id = ps.page_id
             WHERE ' . implode(' AND ', $conditions) . '
             GROUP BY ps.section_type
             ORDER BY MIN(ps.sort_order) ASC, MIN(ps.id) ASC',
            $params
        );

        return array_map(
            static fn(array $row): string => (string) ($row['section_type'] ?? ''),
            array_values(array_filter(
                $rows,
                static fn(array $row): bool => trim((string) ($row['section_type'] ?? '')) !== ''
            ))
        );
    }

    public function findPageSectionById(int $id): ?PageSection
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM page_sections
             WHERE id = ?
             LIMIT 1',
            [$id]
        );

        return $row ? $this->hydratePageSectionFromRow($row) : null;
    }

    public function createPageSection(PageSection $section): int
    {
        $this->exec(
            'INSERT INTO page_sections (
                page_id,
                section_type,
                title,
                content,
                image_url,
                sort_order,
                is_visible,
                button_text,
                button_url,
                subtitle,
                label_text
             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $section->page_id,
                $section->section_type,
                $section->title,
                $section->content,
                $section->image_url,
                $section->sort_order,
                $section->is_visible,
                $section->button_text,
                $section->button_url,
                $section->subtitle,
                $section->label_text,
            ]
        );

        return $this->insertId();
    }

    public function updatePageSection(PageSection $section): bool
    {
        return $this->exec(
            'UPDATE page_sections
             SET page_id = ?,
                 section_type = ?,
                 title = ?,
                 content = ?,
                 image_url = ?,
                 sort_order = ?,
                 is_visible = ?,
                 button_text = ?,
                 button_url = ?,
                 subtitle = ?,
                 label_text = ?
             WHERE id = ?',
            [
                $section->page_id,
                $section->section_type,
                $section->title,
                $section->content,
                $section->image_url,
                $section->sort_order,
                $section->is_visible,
                $section->button_text,
                $section->button_url,
                $section->subtitle,
                $section->label_text,
                $section->id,
            ]
        );
    }

    public function savePageSection(PageSection $section): int
    {
        $existing = $this->fetch(
            'SELECT id
             FROM page_sections
             WHERE page_id = ? AND section_type = ?
             LIMIT 1',
            [$section->page_id, $section->section_type]
        );

        if ($existing !== null) {
            $existingSection = new PageSection(
                id: (int) $existing['id'],
                page_id: $section->page_id,
                section_type: $section->section_type,
                title: $section->title,
                content: $section->content,
                image_url: $section->image_url,
                sort_order: $section->sort_order,
                is_visible: $section->is_visible,
                button_text: $section->button_text,
                button_url: $section->button_url,
                subtitle: $section->subtitle,
                label_text: $section->label_text,
                data: $section->data,
            );

            $this->updatePageSection($existingSection);

            return $existingSection->id ?? 0;
        }

        return $this->createPageSection($section);
    }

    public function deletePageSectionById(int $id): bool
    {
        return $this->exec(
            'DELETE FROM page_sections WHERE id = ?',
            [$id]
        );
    }

    public function deletePageSectionsByPageId(int $pageId): bool
    {
        return $this->exec(
            'DELETE FROM page_sections WHERE page_id = ?',
            [$pageId]
        );
    }
}

