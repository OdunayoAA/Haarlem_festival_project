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

    public function deletePageSectionsByPageId(int $pageId): bool
    {
        return $this->exec(
            'DELETE FROM page_sections WHERE page_id = ?',
            [$pageId]
        );
    }
}