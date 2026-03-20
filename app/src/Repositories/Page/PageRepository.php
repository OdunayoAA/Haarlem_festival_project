<?php

namespace App\Repositories\Page;

use App\Framework\BaseRepository;
use App\Models\Page;

class PageRepository extends BaseRepository implements IPageRepository
{
    private const SELECT_FIELDS = '
        p.id,
        p.page_definition_id,
        p.event_id,
        p.event_type_id,
        p.created_by,
        COALESCE(p.title, e.title) AS title,
        COALESCE(p.slug, e.slug) AS slug,
        et.name AS event_type
    ';

    // Maps one shared page row into the typed page model.
    private function mapRowToPage(array $row): Page
    {
        return Page::fromRow($row);
    }

    // Loads the shared page by its public slug.
    public function findBySlug(string $slug): ?Page
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages p
             LEFT JOIN events e ON e.id = p.event_id
             LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
             WHERE p.slug = ? OR e.slug = ?
             LIMIT 1',
            [$slug, $slug]
        );

        return $row ? $this->mapRowToPage($row) : null;
    }

    // Loads one page by its database id.
    public function findById(int $id): ?Page
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages p
             LEFT JOIN events e ON e.id = p.event_id
             LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
             WHERE p.id = ?
             LIMIT 1',
            [$id]
        );

        return $row ? $this->mapRowToPage($row) : null;
    }

    // Loads the event detail page for one linked event.
    public function findByEventId(int $eventId): ?Page
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages p
             LEFT JOIN events e ON e.id = p.event_id
             LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
             WHERE p.event_id = ?
             LIMIT 1',
            [$eventId]
        );

        return $row ? $this->mapRowToPage($row) : null;
    }

    // Loads the stored page that belongs to one shared page definition.
    public function findByPageDefinitionId(int $pageDefinitionId): ?Page
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages p
             LEFT JOIN events e ON e.id = p.event_id
             LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
             WHERE p.page_definition_id = ?
             LIMIT 1',
            [$pageDefinitionId]
        );

        return $row ? $this->mapRowToPage($row) : null;
    }

    // Loads the landing page for one event type when no event is linked.
    public function findLandingPageByEventTypeId(int $eventTypeId): ?Page
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages p
             LEFT JOIN events e ON e.id = p.event_id
             LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
             WHERE p.event_type_id = ?
               AND p.event_id IS NULL
             LIMIT 1',
            [$eventTypeId]
        );

        return $row ? $this->mapRowToPage($row) : null;
    }

    /**
     * @return Page[]
     */
    // Loads every shared CMS page for the admin library.
    public function findAll(): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM pages p
             LEFT JOIN events e ON e.id = p.event_id
             LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
             ORDER BY p.id ASC'
        );

        return array_map(
            fn(array $row): Page => $this->mapRowToPage($row),
            $rows
        );
    }

    // Creates one shared CMS page record.
    public function create(Page $page): int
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
    public function update(Page $page): bool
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
    public function delete(int $id): bool
    {
        return $this->exec(
            'DELETE FROM pages WHERE id = ?',
            [$id]
        );
    }
}
