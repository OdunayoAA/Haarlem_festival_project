<?php

namespace App\Repository\Page;

use App\Framework\BaseRepository;

class PageRepository extends BaseRepository implements IPageRepository
{
    public static function createDefault(): self
    {
        return new self();
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->fetchOne("
            SELECT
                p.id                                    AS page_id,
                p.event_id,
                p.event_type_id,
                COALESCE(p.title, e.title)              AS title,
                COALESCE(p.slug,  e.slug)               AS slug,
                et.name                                 AS event_type
            FROM pages p
            LEFT JOIN events e       ON e.id  = p.event_id
            LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
            WHERE p.slug = ?
               OR e.slug = ?
            LIMIT 1
        ", [$slug, $slug]);
    }

    public function findSectionsByPageId(int $pageId): array
    {
        return $this->fetchAll("
            SELECT id, page_id, section_type, title, content, image_url
            FROM page_sections
            WHERE page_id = ?
            ORDER BY id ASC
        ", [$pageId]);
    }
}
