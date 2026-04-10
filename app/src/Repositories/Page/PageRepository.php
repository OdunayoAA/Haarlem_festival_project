<?php

namespace App\Repositories\Page;

use App\Framework\BaseRepository;
use App\Models\Database\Content\Page;

class PageRepository extends BaseRepository implements IPageRepository
{
    private const SELECT_FIELDS = '
        page_record.id,
        page_record.page_definition_id,
        page_record.event_id,
        COALESCE(page_record.event_type_id, event_record.event_type_id) AS event_type_id,
        page_record.created_by,
        COALESCE(page_record.title, event_record.title) AS title,
        COALESCE(page_record.slug, event_record.slug) AS slug,
        event_type.name AS event_type,
        COALESCE(page_definition.code, \'\') AS page_definition_code
    ';

    // Maps one shared page row into the typed page model. //
    private function hydratePageFromRow(array $pageRow): Page
    {
        return Page::fromRow($pageRow);
    }

    // Loads the shared page by its public slug. //
    public function findPageBySlug(string $slug): ?Page
    {
        $pageRow = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages page_record
             LEFT JOIN events event_record ON event_record.id = page_record.event_id
             LEFT JOIN cms_page_definitions page_definition ON page_definition.id = page_record.page_definition_id
             LEFT JOIN event_types event_type ON event_type.id = COALESCE(page_record.event_type_id, event_record.event_type_id)
             WHERE page_record.slug = ? OR event_record.slug = ?
             LIMIT 1',
            [$slug, $slug]
        );

        return $pageRow ? $this->hydratePageFromRow($pageRow) : null;
    }

    // Loads one Dance artist detail page by its public slug. //
    public function findDanceArtistDetailBySlug(string $slug): ?Page
    {
        $pageRow = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages page_record
             LEFT JOIN events event_record ON event_record.id = page_record.event_id
             LEFT JOIN cms_page_definitions page_definition ON page_definition.id = page_record.page_definition_id
             LEFT JOIN event_types event_type ON event_type.id = COALESCE(page_record.event_type_id, event_record.event_type_id)
             WHERE page_record.slug = ?
               AND page_record.event_id IS NULL
               AND COALESCE(page_definition.code, \'\') = ?
             LIMIT 1',
            [$slug, 'detail-dance-artist']
        );

        return $pageRow ? $this->hydratePageFromRow($pageRow) : null;
    }

    // Loads one standalone CMS page by its fixed page-definition code. //
    public function findStandaloneByDefinitionCode(string $code): ?Page
    {
        $pageRow = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages page_record
             LEFT JOIN events event_record ON event_record.id = page_record.event_id
             LEFT JOIN cms_page_definitions page_definition ON page_definition.id = page_record.page_definition_id
             LEFT JOIN event_types event_type ON event_type.id = COALESCE(page_record.event_type_id, event_record.event_type_id)
             WHERE page_record.event_id IS NULL
               AND COALESCE(page_definition.code, \'\') = ?
             LIMIT 1',
            [$code]
        );

        return $pageRow ? $this->hydratePageFromRow($pageRow) : null;
    }

    // Loads the event detail page for one linked event. //
    public function findPageByEventId(int $eventId): ?Page
    {
        $pageRow = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages page_record
             LEFT JOIN events event_record ON event_record.id = page_record.event_id
             LEFT JOIN cms_page_definitions page_definition ON page_definition.id = page_record.page_definition_id
             LEFT JOIN event_types event_type ON event_type.id = COALESCE(page_record.event_type_id, event_record.event_type_id)
             WHERE page_record.event_id = ?
             LIMIT 1',
            [$eventId]
        );

        return $pageRow ? $this->hydratePageFromRow($pageRow) : null;
    }

    // Loads the event-detail page-definition id for one event type. //
    public function findEventDetailPageDefinitionId(int $eventTypeId): ?int
    {
        $pageDefinitionRow = $this->fetch(
            'SELECT id
             FROM cms_page_definitions
             WHERE page_type = ? AND event_type_id = ?
             LIMIT 1',
            ['event-detail', $eventTypeId]
        );

        return $pageDefinitionRow !== null ? (int) ($pageDefinitionRow['id'] ?? 0) : null;
    }

    // Loads one page-definition id by its unique CMS code. //
    public function findPageDefinitionIdByCode(string $code): ?int
    {
        $pageDefinitionRow = $this->fetch(
            'SELECT id
             FROM cms_page_definitions
             WHERE code = ?
             LIMIT 1',
            [$code]
        );

        return $pageDefinitionRow !== null ? (int) ($pageDefinitionRow['id'] ?? 0) : null;
    }

    // Loads one page-definition code by its database id. //
    public function findPageDefinitionCodeById(int $pageDefinitionId): ?string
    {
        $pageDefinitionRow = $this->fetch(
            'SELECT code
             FROM cms_page_definitions
             WHERE id = ?
             LIMIT 1',
            [$pageDefinitionId]
        );

        return $pageDefinitionRow !== null ? trim((string) ($pageDefinitionRow['code'] ?? '')) : null;
    }

    /** @return Page[] */
    // Loads every shared CMS page for the admin library. //
    public function findAllPages(): array
    {
        $pageRows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages page_record
             LEFT JOIN events event_record ON event_record.id = page_record.event_id
             LEFT JOIN cms_page_definitions page_definition ON page_definition.id = page_record.page_definition_id
             LEFT JOIN event_types event_type ON event_type.id = COALESCE(page_record.event_type_id, event_record.event_type_id)
             ORDER BY page_record.id ASC'
        );

        return array_map(
            fn(array $pageRow): Page => $this->hydratePageFromRow($pageRow),
            $pageRows
        );
    }

    // Creates one shared CMS page record. //
    public function createPage(Page $page): int
    {
        $this->exec(
            'INSERT INTO pages (page_definition_id, event_id, event_type_id, title, slug, created_by)
             VALUES (?, ?, ?, ?, ?, ?)',
            [
                $page->page_definition_id,
                $page->event_id,
                $page->event_type_id,
                $page->title,
                $page->slug,
                $page->created_by,
            ]
        );

        return $this->insertId();
    }

    // Updates one shared CMS page record. //
    public function updatePage(Page $page): bool
    {
        return $this->exec(
            'UPDATE pages
             SET page_definition_id = ?, event_id = ?, event_type_id = ?, title = ?, slug = ?, created_by = ?
             WHERE id = ?',
            [
                $page->page_definition_id,
                $page->event_id,
                $page->event_type_id,
                $page->title,
                $page->slug,
                $page->created_by,
                $page->id,
            ]
        );
    }

    // Deletes one shared CMS page record. //
    public function deletePageById(int $pageId): bool
    {
        return $this->exec(
            'DELETE FROM pages WHERE id = ?',
            [$pageId]
        );
    }
}

