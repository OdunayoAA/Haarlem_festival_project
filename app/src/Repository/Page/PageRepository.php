<?php
namespace App\Repository\Page;

use App\Framework\BaseRepository;
use App\Models\Page;
use App\Models\PageSection;

class PageRepository extends BaseRepository implements IPageRepository
{
    public static function createDefault(): self
    {
        return new self();
    }

    public function findBySlug(string $slug): ?Page
    {
        $row = $this->fetchOne("
            SELECT
                p.id,
                p.event_id,
                p.event_type_id,
                COALESCE(p.title, e.title) AS title,
                COALESCE(p.slug, e.slug)   AS slug,
                et.name                    AS event_type
            FROM pages p
            LEFT JOIN events e       ON e.id  = p.event_id
            LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
            WHERE p.slug = ? OR e.slug = ?
            LIMIT 1
        ", [$slug, $slug]);

        return $row ? Page::fromRow($row) : null;
    }

    /** @return PageSection[] */
    public function findSectionsByPageId(int $pageId): array
    {
        $rows = $this->fetchAll("
            SELECT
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
            FROM page_sections
            WHERE page_id = ?
            ORDER BY sort_order ASC, id ASC
        ", [$pageId]);

        return array_map(fn($row) => PageSection::fromRow($row), $rows);
    }
}