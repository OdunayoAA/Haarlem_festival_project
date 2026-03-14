<?php

namespace App\Repositories\PageSection;

use App\Framework\BaseRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Models\PageSection;

class PageSectionRepository extends BaseRepository implements IPageSectionRepository
{
    /**
     * All sections for one page — ONE query.
     * This is the main read method used by PageService on every page load.
     * @return PageSection[]
     */
    public function findByPageId(int $pageId): array
    {
        $rows = $this->fetchAll('
            SELECT
                id,
                page_id,
                section_type,
                title,
                content,
                image_url,
                is_visible,
                button_text,
                button_url,
                subtitle,
                label_text
            FROM page_sections
            WHERE page_id = ?
            ORDER BY id ASC
        ', [$pageId]);

        return array_map(fn($row) => PageSection::fromRow($row), $rows);
    }

    /**
     * Specific section types from one page — used by CMS when loading
     * a single section for editing, not the full page.
     * @return PageSection[]
     */
    public function findByPageIdAndTypes(int $pageId, array $types): array
    {
        if (empty($types)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($types), '?'));

        $rows = $this->fetchAll("
            SELECT
                id,
                page_id,
                section_type,
                title,
                content,
                image_url,
                is_visible,
                button_text,
                button_url,
                subtitle,
                label_text
            FROM page_sections
            WHERE page_id      = ?
              AND section_type IN ($placeholders)
            ORDER BY id ASC
        ", [$pageId, ...$types]);

        return array_map(fn($row) => PageSection::fromRow($row), $rows);
    }

    /**
     * Sections for multiple pages — ONE query.
     * Used when building card lists that need section data per event page.
     *
     * @param  int[]                    $pageIds
     * @return array<int, PageSection[]> keyed by page_id
     */
    public function findByPageIds(array $pageIds): array
    {
        if (empty($pageIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($pageIds), '?'));

        $rows = $this->fetchAll("
            SELECT
                id,
                page_id,
                section_type,
                title,
                content,
                image_url,
                is_visible,
                button_text,
                button_url,
                subtitle,
                label_text
            FROM page_sections
            WHERE page_id IN ($placeholders)
            ORDER BY page_id ASC, id ASC
        ", $pageIds);

        $grouped = [];
        foreach ($rows as $row) {
            $grouped[(int) $row['page_id']][] = PageSection::fromRow($row);
        }

        return $grouped;
    }

    public function findById(int $id): ?PageSection
    {
        $row = $this->fetchOne('
            SELECT
                id,
                page_id,
                section_type,
                title,
                content,
                image_url,
                is_visible,
                button_text,
                button_url,
                subtitle,
                label_text
            FROM page_sections
            WHERE id = ?
            LIMIT 1
        ', [$id]);

        return $row ? PageSection::fromRow($row) : null;
    }

    public function create(array $data): int
    {
        $this->exec('
            INSERT INTO page_sections (
                page_id,
                section_type,
                title,
                content,
                image_url,
                is_visible,
                button_text,
                button_url,
                subtitle,
                label_text
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ', [
            $data['page_id'],
            $data['section_type'],
            $data['title']       ?? null,
            $data['content']     ?? null,
            $data['image_url']   ?? null,
            $data['is_visible']  ?? 1,
            $data['button_text'] ?? null,
            $data['button_url']  ?? null,
            $data['subtitle']    ?? null,
            $data['label_text']  ?? null,
        ]);

        return (int) $this->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->exec('
            UPDATE page_sections SET
                section_type = ?,
                title        = ?,
                content      = ?,
                image_url    = ?,
                is_visible   = ?,
                button_text  = ?,
                button_url   = ?,
                subtitle     = ?,
                label_text   = ?
            WHERE id = ?
        ', [
            $data['section_type'],
            $data['title']       ?? null,
            $data['content']     ?? null,
            $data['image_url']   ?? null,
            $data['is_visible']  ?? 1,
            $data['button_text'] ?? null,
            $data['button_url']  ?? null,
            $data['subtitle']    ?? null,
            $data['label_text']  ?? null,
            $id,
        ]);
    }

    /**
     * Insert or update by (page_id, section_type).
     * Safe to call multiple times — never creates duplicates.
     * Used when seeding default sections on new event creation.
     */
    public function upsert(array $data): int
    {
        $this->exec('
            INSERT INTO page_sections (
                page_id,
                section_type,
                title,
                content,
                image_url,
                is_visible,
                button_text,
                button_url,
                subtitle,
                label_text
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                title        = VALUES(title),
                content      = VALUES(content),
                image_url    = VALUES(image_url),
                is_visible   = VALUES(is_visible),
                button_text  = VALUES(button_text),
                button_url   = VALUES(button_url),
                subtitle     = VALUES(subtitle),
                label_text   = VALUES(label_text)
        ', [
            $data['page_id'],
            $data['section_type'],
            $data['title']       ?? null,
            $data['content']     ?? null,
            $data['image_url']   ?? null,
            $data['is_visible']  ?? 1,
            $data['button_text'] ?? null,
            $data['button_url']  ?? null,
            $data['subtitle']    ?? null,
            $data['label_text']  ?? null,
        ]);

        return (int) $this->lastInsertId();
    }

    public function delete(int $id): void
    {
        $this->exec('DELETE FROM page_sections WHERE id = ?', [$id]);
    }

    public function deleteByPageId(int $pageId): void
    {
        $this->exec('DELETE FROM page_sections WHERE page_id = ?', [$pageId]);
    }
}
