<?php

namespace App\Repositories\Cms;

use App\Framework\BaseRepository;
use App\Models\Page;
use App\Models\PageSection;

final class HomepageCmsRepository extends BaseRepository implements IHomepageCmsRepository
{
    // Create default cms repository instance.
    public static function createDefault(): self
    {
        return new self();
    }

    // Save or update one homepage page row.
    public function savePage(Page $page): void
    {
        if ($page->id !== null && $page->id > 0) {
            $this->exec(
                'UPDATE pages
                 SET event_id = ?, event_type_id = ?, title = ?, slug = ?, created_by = ?
                 WHERE id = ?',
                [
                    $page->event_id,
                    $page->event_type_id,
                    $page->title,
                    $page->slug,
                    $page->created_by,
                    $page->id,
                ]
            );

            return;
        }

        $pageId = $this->insertId(
            'INSERT INTO pages (event_id, event_type_id, title, slug, created_by)
             VALUES (?, ?, ?, ?, ?)',
            [
                $page->event_id,
                $page->event_type_id,
                $page->title,
                $page->slug,
                $page->created_by,
            ]
        );

        $page->id = $pageId;
    }

    /** @param PageSection[] $sections */
    // Update homepage section rows by section type.
    public function savePageSections(int $pageId, array $sections): void
    {
        if ($pageId <= 0) {
            return;
        }

        foreach ($sections as $section) {
            if (!$section instanceof PageSection) {
                continue;
            }

            $sectionKey = trim($section->section_type);
            if ($sectionKey === '') {
                continue;
            }

            $existingRows = $this->fetchAll(
                'SELECT id
                 FROM page_sections
                 WHERE page_id = ? AND section_type = ?
                 ORDER BY id ASC',
                [$pageId, $sectionKey]
            );

            if ($existingRows !== []) {
                $primaryId = (int)($existingRows[0]['id'] ?? 0);
                if ($primaryId > 0) {
                    $this->exec(
                        'UPDATE page_sections
                         SET title = ?, content = ?, image_url = ?
                         WHERE id = ? AND page_id = ?',
                        [
                            $section->title,
                            $section->content,
                            $section->image_url,
                            $primaryId,
                            $pageId,
                        ]
                    );

                    $staleIds = array_slice(array_map(static fn(array $row): int => (int)($row['id'] ?? 0), $existingRows), 1);
                    if ($staleIds !== []) {
                        $placeholders = implode(',', array_fill(0, count($staleIds), '?'));
                        $this->exec(
                            "DELETE FROM page_sections WHERE page_id = ? AND id IN ($placeholders)",
                            array_merge([$pageId], $staleIds)
                        );
                    }

                    continue;
                }
            }

            $sectionId = $this->insertId(
                'INSERT INTO page_sections (page_id, section_type, title, content, image_url)
                 VALUES (?, ?, ?, ?, ?)',
                [
                    $pageId,
                    $sectionKey,
                    $section->title,
                    $section->content,
                    $section->image_url,
                ]
            );

            $section->id = $sectionId;
            $section->page_id = $pageId;
        }
    }
}