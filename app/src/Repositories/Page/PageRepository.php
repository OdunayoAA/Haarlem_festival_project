<?php

namespace App\Repositories\Page;

use App\Framework\BaseRepository;
use App\Repositories\Page\IPageRepository;
use App\Models\Page;

class PageRepository extends BaseRepository implements IPageRepository
{
    /**
     * Resolve a page by slug — handles both page.slug and event.slug.
     * Joins events + event_types so the result always carries event_type name
     * which PageService uses to know which sections need dynamic enrichment.
     */
    public function findBySlug(string $slug): ?Page
    {
        $row = $this->fetchOne('
            SELECT
                p.id,
                p.event_id,
                p.event_type_id,
                COALESCE(p.title,  e.title) AS title,
                COALESCE(p.slug,   e.slug)  AS slug,
                et.name                     AS event_type
            FROM pages p
            LEFT JOIN events e       ON e.id  = p.event_id
            LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
            WHERE p.slug = ? OR e.slug = ?
            LIMIT 1
        ', [$slug, $slug]);

        return $row ? Page::fromRow($row) : null;
    }

    public function findById(int $id): ?Page
    {
        $row = $this->fetchOne('
            SELECT
                p.id,
                p.event_id,
                p.event_type_id,
                COALESCE(p.title,  e.title) AS title,
                COALESCE(p.slug,   e.slug)  AS slug,
                et.name                     AS event_type
            FROM pages p
            LEFT JOIN events e       ON e.id  = p.event_id
            LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
            WHERE p.id = ?
            LIMIT 1
        ', [$id]);

        return $row ? Page::fromRow($row) : null;
    }

    /**
     * All pages — used by CMS page listing.
     * @return array[]
     */
    public function findAll(): array
    {
        return $this->fetchAll('
            SELECT
                p.id,
                p.event_id,
                p.event_type_id,
                COALESCE(p.title,  e.title) AS title,
                COALESCE(p.slug,   e.slug)  AS slug,
                et.name                     AS event_type
            FROM pages p
            LEFT JOIN events e       ON e.id  = p.event_id
            LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
            ORDER BY p.id ASC
        ', []);
    }

    public function createPage(array $data): int
    {
        $this->exec('
            INSERT INTO pages (
                event_id,
                event_type_id,
                title,
                slug,
                created_by
            ) VALUES (?, ?, ?, ?, ?)
        ', [
            $data['event_id']      ?? null,
            $data['event_type_id'] ?? null,
            $data['title']         ?? null,
            $data['slug']          ?? null,
            $data['created_by'],
        ]);

        return (int) $this->lastInsertId();
    }

    public function updatePage(int $id, array $data): void
    {
        $this->exec('
            UPDATE pages SET
                title = ?,
                slug  = ?
            WHERE id = ?
        ', [
            $data['title'] ?? null,
            $data['slug']  ?? null,
            $id,
        ]);
    }

    public function deletePage(int $id): void
    {
        $this->exec('DELETE FROM pages WHERE id = ?', [$id]);
    }
}
