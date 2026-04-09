<?php

namespace App\Repositories\Page;

use App\Framework\BaseRepository;
use App\Models\Database\Content\Page;

class PageRepository extends BaseRepository implements IPageRepository
{
    private const SELECT_FIELDS = '
        p.id,
        p.page_definition_id,
        p.event_id,
        COALESCE(p.event_type_id, e.event_type_id) AS event_type_id,
        p.created_by,
        COALESCE(p.title, e.title) AS title,
        COALESCE(p.slug, e.slug) AS slug,
        et.name AS event_type,
        COALESCE(pd.code, \'\') AS page_definition_code
    ';

    // Maps one shared page row into the typed page model.
    private function hydratePageFromRow(array $row): Page
    {
        return Page::fromRow($row);
    }

    // Loads the shared page by its public slug.
    public function findPageBySlug(string $slug): ?Page
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages p
             LEFT JOIN events e ON e.id = p.event_id
             LEFT JOIN cms_page_definitions pd ON pd.id = p.page_definition_id
             LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
             WHERE p.slug = ? OR e.slug = ?
             LIMIT 1',
            [$slug, $slug]
        );

        return $row ? $this->hydratePageFromRow($row) : null;
    }

    // Loads one Dance artist detail page by its public slug.
    public function findDanceArtistDetailBySlug(string $slug): ?Page
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages p
             LEFT JOIN events e ON e.id = p.event_id
             LEFT JOIN cms_page_definitions pd ON pd.id = p.page_definition_id
             LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
             WHERE p.slug = ?
               AND p.event_id IS NULL
               AND COALESCE(pd.code, \'\') = ?
             LIMIT 1',
            [$slug, 'detail-dance-artist']
        );

        return $row ? $this->hydratePageFromRow($row) : null;
    }

    // Loads one page by its database id.
    public function findPageById(int $id): ?Page
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages p
             LEFT JOIN events e ON e.id = p.event_id
             LEFT JOIN cms_page_definitions pd ON pd.id = p.page_definition_id
             LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
             WHERE p.id = ?
             LIMIT 1',
            [$id]
        );

        return $row ? $this->hydratePageFromRow($row) : null;
    }

    // Loads one standalone CMS page by its fixed page-definition code. //
    public function findStandaloneByDefinitionCode(string $code): ?Page
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages p
             LEFT JOIN events e ON e.id = p.event_id
             LEFT JOIN cms_page_definitions pd ON pd.id = p.page_definition_id
             LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
             WHERE p.event_id IS NULL
               AND COALESCE(pd.code, \'\') = ?
             LIMIT 1',
            [$code]
        );

        return $row ? $this->hydratePageFromRow($row) : null;
    }

    // Loads the event detail page for one linked event.
    public function findPageByEventId(int $eventId): ?Page
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages p
             LEFT JOIN events e ON e.id = p.event_id
             LEFT JOIN cms_page_definitions pd ON pd.id = p.page_definition_id
             LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
             WHERE p.event_id = ?
             LIMIT 1',
            [$eventId]
        );

        return $row ? $this->hydratePageFromRow($row) : null;
    }

    // Loads the event-detail page-definition id for one event type.
    public function findEventDetailPageDefinitionId(int $eventTypeId): ?int
    {
        $row = $this->fetch(
            'SELECT id
             FROM cms_page_definitions
             WHERE page_type = ? AND event_type_id = ?
             LIMIT 1',
            ['event-detail', $eventTypeId]
        );

        return $row !== null ? (int) ($row['id'] ?? 0) : null;
    }

    // Loads one page-definition id by its unique CMS code.
    public function findPageDefinitionIdByCode(string $code): ?int
    {
        $row = $this->fetch(
            'SELECT id
             FROM cms_page_definitions
             WHERE code = ?
             LIMIT 1',
            [$code]
        );

        return $row !== null ? (int) ($row['id'] ?? 0) : null;
    }

    // Loads one page-definition code by its database id.
    public function findPageDefinitionCodeById(int $pageDefinitionId): ?string
    {
        $row = $this->fetch(
            'SELECT code
             FROM cms_page_definitions
             WHERE id = ?
             LIMIT 1',
            [$pageDefinitionId]
        );

        return $row !== null ? trim((string) ($row['code'] ?? '')) : null;
    }

    // Loads the first real page that uses the selected definition as the editable template source.
    public function findTemplatePageByDefinitionId(int $pageDefinitionId): ?Page
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages p
             LEFT JOIN events e ON e.id = p.event_id
             LEFT JOIN cms_page_definitions pd ON pd.id = p.page_definition_id
             LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
             WHERE p.page_definition_id = ?
             ORDER BY p.id ASC
             LIMIT 1',
            [$pageDefinitionId]
        );

        return $row ? $this->hydratePageFromRow($row) : null;
    }

    /**
     * @return Page[]
     */
    // Loads every shared CMS page for the admin library.
    public function findAllPages(): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages p
             LEFT JOIN events e ON e.id = p.event_id
             LEFT JOIN cms_page_definitions pd ON pd.id = p.page_definition_id
             LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
             ORDER BY p.id ASC'
        );

        return array_map(
            fn(array $row): Page => $this->hydratePageFromRow($row),
            $rows
        );
    }

    // Creates one shared CMS page record.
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

    // Updates one shared CMS page record.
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

    // Deletes one shared CMS page record.
    public function deletePageById(int $id): bool
    {
        return $this->exec(
            'DELETE FROM pages WHERE id = ?',
            [$id]
        );
    }
}

