<?php

namespace App\Repository;

use App\Framework\BaseRepository;
use App\Models\Page;
use App\Models\PageSection;
use App\Repository\Page\IPageRepository;
use App\Repository\Page\PageRepository;

final class HomepageRepository extends BaseRepository implements IHomepageRepository
{
    // Initialize homepage repository with optional page repository dependency.
    public function __construct(
        private ?IPageRepository $pageRepository = null,
    ) {
        $this->pageRepository ??= PageRepository::createDefault();
    }

    // Load the homepage page record.
    public function findHomepagePage(): ?Page
    {
        $homepagePageRow = $this->pageRepository->findBySlug('home');
        if (!$homepagePageRow) {
            return null;
        }

        return new Page(
            id: (int)($homepagePageRow['page_id'] ?? 0),
            event_id: isset($homepagePageRow['event_id']) ? (int)$homepagePageRow['event_id'] : null,
            event_type_id: isset($homepagePageRow['event_type_id']) ? (int)$homepagePageRow['event_type_id'] : null,
            title: $homepagePageRow['title'] ?? null,
            slug: $homepagePageRow['slug'] ?? null,
            created_by: 1,
        );
    }

    /** @return PageSection[] */
    // Load all homepage section rows for one page id.
    public function findHomepageSections(int $pageId): array
    {
        if ($pageId <= 0) {
            return [];
        }

        $sectionRows = $this->fetchAll(
            'SELECT id, page_id, section_type, title, content, image_url
             FROM page_sections
             WHERE page_id = ?
             ORDER BY id ASC',
            [$pageId]
        );

        return array_map(
            fn(array $row): PageSection => new PageSection(
                (int)($row['id'] ?? 0),
                (int)($row['page_id'] ?? $pageId),
                (string)($row['section_type'] ?? ''),
                $row['title'] ?? null,
                $row['content'] ?? null,
                $row['image_url'] ?? null,
            ),
            $sectionRows
        );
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
    // Save or upsert homepage section rows by section type.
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