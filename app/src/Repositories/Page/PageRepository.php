<?php

namespace App\Repositories\Page;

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

    /** @return array<int, array<string, mixed>> */
    public function getAllPages(): array
    {
        return $this->fetchAll("
            SELECT
                p.id,
                p.event_id,
                p.event_type_id,
                COALESCE(p.title, e.title) AS title,
                COALESCE(p.slug, e.slug)   AS slug,
                et.name                    AS event_type,
                (
                    SELECT COUNT(*)
                    FROM page_sections ps
                    WHERE ps.page_id = p.id
                ) AS sections_count
            FROM pages p
            LEFT JOIN events e       ON e.id = p.event_id
            LEFT JOIN event_types et ON et.id = COALESCE(p.event_type_id, e.event_type_id)
            ORDER BY p.id ASC
        ");
    }

    public function findPageRowById(int $id): ?array
    {
        return $this->fetchOne("
            SELECT
                id,
                event_id,
                event_type_id,
                title,
                slug,
                created_by
            FROM pages
            WHERE id = ?
            LIMIT 1
        ", [$id]);
    }

    public function createPage(array $data): int
    {
        $this->exec("
            INSERT INTO pages (
                event_id,
                event_type_id,
                title,
                slug,
                created_by
            ) VALUES (?, ?, ?, ?, ?)
        ", [
            $data['event_id'],
            $data['event_type_id'],
            $data['title'],
            $data['slug'],
            $data['created_by'],
        ]);

        return (int) $this->lastInsertId();
    }

    public function updatePage(int $id, array $data): void
    {
        $this->exec("
            UPDATE pages
            SET
                event_id = ?,
                event_type_id = ?,
                title = ?,
                slug = ?
            WHERE id = ?
        ", [
            $data['event_id'],
            $data['event_type_id'],
            $data['title'],
            $data['slug'],
            $id,
        ]);
    }

    public function deletePage(int $id): void
    {
        $this->exec("
            DELETE FROM pages
            WHERE id = ?
        ", [$id]);
    }

    public function findSectionById(int $id): ?PageSection
    {
        $row = $this->fetchOne("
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
            WHERE id = ?
            LIMIT 1
        ", [$id]);

        return $row ? PageSection::fromRow($row) : null;
    }

    public function createSection(array $data): int
    {
        $this->exec("
            INSERT INTO page_sections (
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
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ", [
            $data['page_id'],
            $data['section_type'],
            $data['title'],
            $data['content'],
            $data['image_url'],
            $data['sort_order'],
            $data['is_visible'],
            $data['button_text'],
            $data['button_url'],
            $data['subtitle'],
            $data['label_text'],
        ]);

        return (int) $this->lastInsertId();
    }

    public function updateSection(int $id, array $data): void
    {
        $this->exec("
            UPDATE page_sections
            SET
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
            WHERE id = ?
        ", [
            $data['section_type'],
            $data['title'],
            $data['content'],
            $data['image_url'],
            $data['sort_order'],
            $data['is_visible'],
            $data['button_text'],
            $data['button_url'],
            $data['subtitle'],
            $data['label_text'],
            $id,
        ]);
    }

    public function deleteSection(int $id): void
    {
        $this->exec("
            DELETE FROM page_sections
            WHERE id = ?
        ", [$id]);
    }
    
    public function getAllEventTypes(): array
    {
        return $this->fetchAll("
            SELECT id, name
                FROM event_types
                ORDER BY name ASC
        ");
    }

    public function getAllEvents(): array
    {
        return $this->fetchAll("
            SELECT
                e.id,
                e.title,
                e.slug,
                et.name AS event_type
            FROM events e
            JOIN event_types et ON et.id = e.event_type_id
            ORDER BY et.name ASC, e.title ASC
        ");
    }
}